<?php

function construct()
{
    load_model('index');
}

function partnerAction(){
    load_view('partner');
}

function partresAction(){
    load_view('partres');
}

function partservAction(){
    load_view('partserv');
}

function parttechAction(){
    load_view('parttech');
}