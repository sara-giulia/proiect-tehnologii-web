<?php

class RssModel{

    public function getClasamentData($userCount){
        $userCount = (int)$userCount;

        $clasamentQuery = "SELECT u.username, u.id as id_user, un.puncte FROM utilizatori u
                            JOIN utilizatori_normali un ON u.id = un.id_utilizator 
                            ORDER BY un.puncte DESC LIMIT $userCount";
        return DB::getData($clasamentQuery);
    }
}
