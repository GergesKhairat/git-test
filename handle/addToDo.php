<?php
require_once '../App.php';
//check
if ($request->check($request->post('submit'))) {
    $title = $request->filter($request->post('title'));
    $validation->validate("title", $title, ["Required", "Str"]);
    $errors = $validation->getError();
    if ($errors != false) {
        $session->set('errors', $errors);
        $request->redirect("../index.php");
    } else {
        $result = $conn->prepare("insert into tasks(`title`)values(:title)");
        $result->bindParam(":title", $title, PDO::PARAM_STR);
        $out = $result->execute();
        if ($out) {
            $session->set("success", "Task added successfully");
            $request->redirect("../index.php");
        } else {
            $session->set('errors', ['error while Adding']);
            $request->redirect("../index.php");
        }
    }
} else {
    $request->redirect("../index.php");
}
