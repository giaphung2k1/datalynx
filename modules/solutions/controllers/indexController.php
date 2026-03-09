<?php

function construct()
{
    load_model('index');
}

function indexAction(){
    load_view('index');
}

function legmodAction(){
    load_view('legmod');
}

function crampAction(){
    load_view('cramp');
}