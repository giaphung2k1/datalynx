<?php

function construct()
{
    load_model('index');
}

function indexAction()
{
    load_view('index');
}

function dataservAction(){
    load_view('dataserv');
}

function trialAction(){
    load_view('trial');
}

function aboutAction(){
    load_view('about');
}

function legmodlndAction(){
    load_view('legmodlnd');
}

function aiprepAction(){
    load_view('aiprep');
}

function crmplndAction(){
    load_view('crmplnd');
}

function check_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
