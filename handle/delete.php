<?php
require_once '../App.php';
if ($request->check($request->get("id"))) {
    $id = $request->get("id");
    $result = $conn->prepare("select * from tasks where id=:id");
    $result->bindParam(":id", $id, PDO::PARAM_INT);
    $result->execute();
    if ($result->rowCount() == 1) {
        $result = $conn->prepare("delete from tasks where id=:id");
        $result->bindParam(":id", $id, PDO::PARAM_INT);
        $out = $result->execute();
        if ($out) {
            $session->set("success", "deleted successfully");
            $request->redirect("../index.php");
        } else {
            $session->set("errors", ['error while deleting']);
            $request->redirect("../index.php");
        }
    } else {
        echo "no data founded";
    }
} else {
    $request->redirect("../index.php");
}
