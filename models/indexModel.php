<?php

class IndexModel {

    // ia toate categoriile pentru pagina principala
    public function getCategorii() {
        return DB::getData("SELECT id, nume, imagine, slug FROM categorii");
    }
}

