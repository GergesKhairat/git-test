<?php
require_once '../App.php';
if ($request->check($request->get("status")) && $request->check($request->get("id"))) {
    $status = $request->get("status");
    $id = $request->get("id");
    if ($status == "all") {
        $status = "doing";
    } else {
        $status = "done";
    }
    $result = $conn->prepare("select * from tasks where id=:id");
    $result->bindParam(":id", $id, PDO::PARAM_INT);
    $result->execute();
    if ($result->rowCount() == 1) {
        $result = $conn->prepare("update tasks set status=:status where id=:id");
        $result->bindParam(":status", $status, PDO::PARAM_STR);
        $result->bindParam(":id", $id, PDO::PARAM_INT);
        $out = $result->execute();
        if ($out) {
            $session->set("success", "updated successfully");
            $request->redirect("../index.php");
        } else {
            $session->set("errors", ["error while update"]);
            $request->redirect("../index.php");
        }
    } else {
        echo "no data founded";
    }
} else {
    $request->redirect("../index.php");
}
