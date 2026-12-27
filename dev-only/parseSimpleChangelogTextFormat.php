<?php require '../require.php';
header('content-type: application/json');

echo 'php://input'
        |> file_get_contents(...)
        |> parseSimpleChangelogTextFormat(...)
        |> json_encode(...);
//
