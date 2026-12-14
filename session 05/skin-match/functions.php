<?php

function get_etapes() {
    $contenu = file_get_contents('projets.json');

    $data = json_decode($contenu, true);

    return $data;
}

?>