<?php

class AdminPanelModel {


    public function getAdminRank($user_id){
        $rankQuery = 'SELECT rank FROM admin WHERE id_utilizator = ?';
        return DB::getRow($rankQuery, [$user_id])['rank'];
    }



    public function getInferiorAdmins($currentRank){
        $inferiorAdminsQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, a.rank 
                  FROM utilizatori u 
                  JOIN admin a ON a.id_utilizator = u.id 
                  WHERE a.rank < ?';
        return DB::getData($inferiorAdminsQuery, [$currentRank]);
    }

    public function getAllAdmins(){
        $inferiorAdminsQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, a.rank 
                  FROM utilizatori u 
                  JOIN admin a ON a.id_utilizator = u.id 
                  ORDER BY a.rank ASC';
        return DB::getData($inferiorAdminsQuery, []);
    }



    public function getNormalUsers(){
        $getAllNormalUsersQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, un.puncte
                  FROM utilizatori u
                  JOIN utilizatori_normali un ON un.id_utilizator = u.id
                  WHERE u.status_cont = ?
                  AND u.id NOT IN 
                  (SELECT id_utilizator FROM admin)';
        return DB::getData($getAllNormalUsersQuery, ['Activ']);
    }

    public function getBannedUsers(){
        $getAllBannedUsersQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, un.puncte
                  FROM utilizatori u
                  JOIN utilizatori_normali un ON un.id_utilizator = u.id
                  WHERE u.status_cont = ?
                  AND u.id NOT IN 
                  (SELECT id_utilizator FROM admin)';
        return DB::getData($getAllBannedUsersQuery, ['Banned']);
    }


    public function updateRank($targetId, $newRank, $isAdmin){
        if($newRank < 1){
            return;
        }
        try {
            DB::beginTransaction();

            if($isAdmin){
                $updateQuery = 'UPDATE admin
                                SET rank = ?
                                WHERE id_utilizator = ?';
                DB::execute($updateQuery, [$newRank, $targetId]);
            }
            else{
                $insertQuery = 'INSERT INTO admin (id_utilizator, rank)
                                VALUES (?, ?)';
                DB::execute($insertQuery, [$targetId, $newRank]);    
                $removeQuery = 'DELETE FROM utilizatori_normali
                                    WHERE id_utilizator = ?';
                DB::execute($removeQuery, [$targetId]);
            }

            DB::commit();
        } catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    public function canBanUsers($rank){
        return $rank > 1;
    }


    public function removeAdmin($targetId){
        try {
            DB::beginTransaction();
            $query = 'DELETE FROM admin WHERE id_utilizator = ?';
            DB::execute($query, [$targetId]);
            $insertQuery = 'INSERT INTO utilizatori_normali(id_utilizator, puncte)
                            VALUES(?, 0)';
            DB::execute($insertQuery, [$targetId]);
            DB::commit();
        } catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    
    public function changeAccountStatus($targetId, $isBan){
        $accountStatus = 'Banned';
        if(!$isBan){
            $accountStatus = 'Activ';
        }
        try {
            DB::beginTransaction();
                $banQuery = 'UPDATE utilizatori 
                            SET status_cont = ?
                            WHERE id = ?';
            DB::execute($banQuery, [$accountStatus, $targetId]);
            DB::commit();
        } catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    
    public function targetCanBeManaged($currentRank, $targetId){
        $query = 'SELECT rank FROM admin WHERE id_utilizator = ?';
        $targetRank = DB::getRow($query, [$targetId])['rank'] ?? 0;
        return $targetRank < $currentRank;
    }

    
    public function getOwnedLessons($userId){
        $query = 'SELECT l.id AS id_lectie, l.titlu, l.status, l.dificultate, l.imagine_banner, 
                         c.nume as categorie, l.data_publicare, t.id AS id_test
                  FROM lectii l
                  LEFT JOIN categorii c ON c.id = l.id_categorie
                  LEFT JOIN teste t ON l.id = t.id_lectie
                  WHERE l.id_autor = ?
                  AND l.status = ?
                  ORDER BY l.data_publicare DESC';
        return DB::getData($query, [$userId, 'publicata']);
    }



    public function deleteLesson($targetId, $userId){
        try{
            DB::beginTransaction();
            $query = 'DELETE FROM lectii
                    WHERE id = ? AND id_autor = ?';
            
            DB::execute($query, [$targetId, $userId]);
            DB::commit();
        }
        catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        
    }




    public function getDrafts($userId){
        $query = 'SELECT l.id, l.titlu, l.dificultate,
                         c.nume as categorie, l.data_publicare
                  FROM lectii l
                  LEFT JOIN categorii c ON c.id = l.id_categorie
                  WHERE l.id_autor = ? AND l.status = ?
                  ORDER BY l.data_publicare DESC';
        return DB::getData($query, [$userId, 'draft']);
    }
}