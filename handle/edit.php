<?php
require_once '../App.php';
if ($request->check($request->post("submit")) && $request->check($request->get("id"))) {
    $id = $request->get("id");
    $title = $request->post("title");
    $result = $conn->prepare("select * from tasks where id=:id");
    $result->bindParam(":id", $id, PDO::PARAM_INT);
    $result->execute();
    if ($result->rowCount() == 1) {
        $result = $conn->prepare("update tasks set title=:title where id=:id");
        $result->bindParam(":id", $id, PDO::PARAM_INT);
        $result->bindParam(":title", $title, PDO::PARAM_STR);
        $out = $result->execute();
        if ($out) {
            $session->set("success", "updated successfully");
            $request->redirect("../index.php");
        }else{
            $session->set("errors", ["error while updating"]);
            $request->redirect("../index.php");
        }
    } else {
        echo "no data founded";
    }
} else {
    $request->redirect("../index.php");
}
