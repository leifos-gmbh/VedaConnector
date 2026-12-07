<?php

declare(strict_types=1);

namespace Leifos\VedaConnector\I\PDFSendStatus\Table;

interface HandlerInterface
{
    public const string ALL_OBJECTS = "ALL_OBJECTS";
    public const string TABLE_ID = "send_status";
    public const string ROW_ID = "row_ids";
    public const string TABLE_COL_COURSE_OID = "tr_crs_oid";
    public const string TABLE_COL_PARTICIPANT_OID = "tr_participant_oid";
    public const string TABLE_COL_PASSED_STATUS = "tr_passed_status";
    public const string TABLE_COL_PASSED_DATE = "tr_passed_date";
    public const string TABLE_COL_SEND_STATUS = "tr_send_status";
    public const string TABLE_COL_SEND_DATE = "tr_send_date";
    public const string TABLE_COL_ERROR_CODE = "tr_error_code";
    public const string LNG_TABLE_COL_COURSE_OID = "tr_crs_oid";
    public const string LNG_TABLE_COL_PARTICIPANT_OID = "tr_participant_oid";
    public const string LNG_TABLE_COL_PASSED_STATUS = "tr_passed_status";
    public const string LNG_TABLE_COL_PASSED_DATE = "tr_passed_date";
    public const string LNG_TABLE_COL_SEND_STATUS = "tr_send_status";
    public const string LNG_TABLE_COL_SEND_DATE = "tr_send_date";
    public const string LNG_TABLE_COL_ERROR_CODE = "tr_error_code";
    public const string LNG_TABLE_NAME = "send_status_table_name";

    public function handleCommands(): void;

    public function getHTML(): string;
}
