<?php

declare(strict_types=1);

use Leifos\VedaConnector\I\PluginInterface;
use ILIAS\Cron\CronHookPlugin;
use ILIAS\Cron\CronJob;

class ilVedaConnectorPlugin extends CronHookPlugin implements ilAppEventListener, PluginInterface
{
    protected const string COURSE_SERVICE = 'components/ILIAS/Course';
    protected const string USER_SERVICE = 'components/ILIAS/User';
    protected const string OBJECT_SERVICE = 'components/ILIAS/ILIASObject';
    protected const string TRACKING_SERVICE = 'components/ILIAS/Tracking';
    protected const string CERTIFICATE_SERVICE = 'components/ILIAS/Certificate';
    protected const string EVENT_UPDATE_PASSWORD = 'passwordChanged';
    protected const string EVENT_CERTIFICATE_ISSUED = 'certificateIssued';
    protected const string EVENT_DELETE_USER = 'deleteUser';
    protected const string EVENT_AFTER_CLONING = 'afterCloning';
    protected const string EVENT_AFTER_CLONING_DEPENDENCIES = 'afterCloningDependencies';
    protected const string EVENT_UPDATE_STATUS = 'updateStatus';
    protected const string EVENT_PASSED_COURSE = 'participantHasPassedCourse';
    protected const string EVENT_ADD_PARTICIPANT = 'addParticipant';
    protected const string EVENT_ASSIGN_USER = 'assignUser';

    protected static ?ilVedaConnectorPlugin $instance;
    protected ilComponentFactory $component_factory;

    public function __construct(
        ilDBInterface $db,
        ilComponentRepositoryWrite $component_repository,
        string $id
    ) {
        global $DIC;
        $this->component_factory = $DIC['component.factory'];
        parent::__construct($db, $component_repository, $id);
    }

    public static function getInstance(): ilVedaConnectorPlugin
    {
        global $DIC;
        if (isset(self::$instance)) {
            return self::$instance;
        }
        /** @var ilComponentFactory $component_factory */
        $component_factory = $DIC["component.factory"];
        /** @var ilVedaConnectorPlugin $plugin */
        $plugin = $component_factory->getPlugin(PluginInterface::PLUGIN_ID);
        return $plugin;
    }

    public function getPluginName() : string
    {
        return PluginInterface::PNAME;
    }

    /**
     * @return ilVedaConnectorCronJob[]
     */
    public function getCronJobInstances() : array
    {
        return [
            new ilVedaConnectorFastCronJob(),
            new ilVedaConnectorCronJob(),
            new ilVedaConnectorCertificateCronJob()
        ];
    }

    public function getCronJobInstance(string $jobId) : CronJob
    {
        return match ($jobId) {
            ilVedaConnectorFastCronJob::JOB_ID => new ilVedaConnectorFastCronJob(),
            ilVedaConnectorCertificateCronJob::JOB_ID => new ilVedaConnectorCertificateCronJob(),
            default => new ilVedaConnectorCronJob()
        };
    }

    public static function handleEvent(string $a_component, string $a_event, array $a_parameter): void
    {
        $plugin = self::getInstance();
        $veda_factory = new \Leifos\VedaConnector\Factory();
        $api = $veda_factory->api()->handler();
        $user_db_manager = $veda_factory->userStatus()->db()->handler();
        if (
            $a_component == self::USER_SERVICE &&
            $a_event == self::EVENT_UPDATE_PASSWORD
        ) {
            $api->handlePasswordChanged((int) $a_parameter['usr_id']);
        }
        if (
            $a_component == self::USER_SERVICE &&
            $a_event == self::EVENT_DELETE_USER
        ) {
            $user_db_manager->deleteById((int) $a_parameter['usr_id']);
        }
        if (
            $a_component == self::OBJECT_SERVICE &&
            $a_event == self::EVENT_AFTER_CLONING
        ) {
            $api->handleAfterCloningSIFAEvent(
                (int) $a_parameter['source_id'],
                (int) $a_parameter['target_id'],
                (int) $a_parameter['copy_id']
            );
            $api->handleAfterCloningStandardEvent(
                (int) $a_parameter['source_id'],
                (int) $a_parameter['target_id'],
                (int) $a_parameter['copy_id']
            );
        }
        if (
            $a_component == self::OBJECT_SERVICE &&
            $a_event == self::EVENT_AFTER_CLONING_DEPENDENCIES
        ) {
            $api->handleAfterCloningDependenciesSIFAEvent(
                (int) $a_parameter['source_id'],
                (int) $a_parameter['target_id'],
                (int) $a_parameter['copy_id']
            );
            $api->handleAfterCloningDependenciesStandardEvent(
                (int) $a_parameter['source_id'],
                (int) $a_parameter['target_id'],
                (int) $a_parameter['copy_id']
            );
        }
        if (
            $a_component == self::TRACKING_SERVICE &&
            $a_event == self::EVENT_UPDATE_STATUS
        ) {
            $api->handleTrackingEvent(
                (int) $a_parameter['obj_id'],
                (int) $a_parameter['usr_id'],
                (int) $a_parameter['status']
            );
        }
        if (
            $a_component == self::CERTIFICATE_SERVICE &&
            $a_event == self::EVENT_CERTIFICATE_ISSUED
        ) {
            $api->handleCertificateIssuedEvent(
                $a_parameter['certificate']
            );
        }
        if (
            $a_component == self::OBJECT_SERVICE
        ) {
            $api->handleCloningFailed();
        }
    }
}
