<?php

class AdminPanelModel {

    //Returneaza rangul de administrator al unui utilizator sau null, daca acesta nu are functii administrative.
    public function getAdminRank($user_id){
        $rankQuery = 'SELECT rank FROM admin WHERE id_utilizator = ?';
        return DB::getRow($rankQuery, [$user_id])['rank'];
    }


    //Returneaza administratorii de rang inferior fata de apelant.
    public function getInferiorAdmins($currentRank){
        $inferiorAdminsQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, a.rank 
                  FROM utilizatori u 
                  JOIN admin a ON a.id_utilizator = u.id 
                  WHERE a.rank < ?';
        return DB::getData($inferiorAdminsQuery, [$currentRank]);
    }

    //Returneaza toti administratorii de pe site
    public function getAllAdmins(){
        $inferiorAdminsQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, a.rank 
                  FROM utilizatori u 
                  JOIN admin a ON a.id_utilizator = u.id 
                  ORDER BY a.rank ASC';
        return DB::getData($inferiorAdminsQuery, []);
    }



    //  Returneaza toti utilizatorii "normali", a.k.a. cei fara rol administrativ, care nu sunt banati
    public function getNormalUsers(){
        $getAllNormalUsersQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, un.puncte
                  FROM utilizatori u
                  JOIN utilizatori_normali un ON un.id_utilizator = u.id
                  WHERE u.status_cont = ?
                  AND u.id NOT IN 
                  (SELECT id_utilizator FROM admin)';
        return DB::getData($getAllNormalUsersQuery, ['Activ']);
    }

    //  Returneaza toti utilizatorii banati de pe site
    public function getBannedUsers(){
        $getAllBannedUsersQuery = 'SELECT u.id, u.username, u.email, u.poza_profil, un.puncte
                  FROM utilizatori u
                  JOIN utilizatori_normali un ON un.id_utilizator = u.id
                  WHERE u.status_cont = ?
                  AND u.id NOT IN 
                  (SELECT id_utilizator FROM admin)';
        return DB::getData($getAllBannedUsersQuery, ['Banned']);
    }

    /*
        Actualizeaza rangul unui utilizator. Functia este indisponibila administratorilor de rang 1.
        Daca utilizatorul nu este deja admin, acesta va fi promovat la rolul de administrator cu rangul dorit.
    */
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

    //Functie helper, care verifica daca un utilizator are rangul suficient de mare pentru a bana utilizatori.

    public function canBanUsers($rank){
        return $rank > 1;
    }


    //Functie pentru eliminarea rolului de administrator al unui utilizator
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

    //Functie pentru actualizarea statusului contului unui student (Activ sau Banned)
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

    /*
        Functie helper pentru a verifica daca un utilizator poate fi administrat. Acestia sunt reprezentati de 
        utilizatorii "normali" si de administratorii de rang inferior fata de apelant.

    */

    public function targetCanBeManaged($currentRank, $targetId){
        $query = 'SELECT rank FROM admin WHERE id_utilizator = ?';
        $targetRank = DB::getRow($query, [$targetId])['rank'] ?? 0;
        return $targetRank < $currentRank;
    }

    /*
        Functie helper pentru a verifica daca o lectie poate fi gestionata. Un administrator poate gestiona lectiile
        proprii sau ale administratorilor de rang inferior
        
    */

    public function lessonCanBeManaged($lessonId, $rank, $userId){
        $query =    'SELECT rank FROM admin a
                     JOIN lectii l ON l.id_autor = a.id_utilizator
                     WHERE l.id = ?';
        $targetRank = DB::getRow($query, [$lessonId])['rank'] ?? 0;

        $isLessonOwnerQuery = 'SELECT id_autor FROM lectii WHERE id = ?';
        $isLessonOwner = DB::getRow($isLessonOwnerQuery, [$lessonId])['id_autor'] ?? 0;

        return ($isLessonOwner == $userId || $targetRank < $rank);
    }

    //Functie helper pentru returnarea id-ului de lectie asociate unui test.
    public function getLessonIdByTestId($testId){
        $query = 'SELECT id_lectie FROM teste WHERE id = ?';
        return DB::getRow($query, [$testId])['id_lectie'] ?? 0;
    }



    // Returneaza date de la toate lectiile detinute de apelant.
    public function getOwnedLessons($userId){
        $query = 'SELECT l.id AS id_lectie, l.titlu, l.status, l.dificultate, l.imagine_banner, 
                         c.nume as categorie, l.data_publicare, l.slug, t.id AS id_test
                  FROM lectii l
                  LEFT JOIN categorii c ON c.id = l.id_categorie
                  LEFT JOIN teste t ON l.id = t.id_lectie
                  WHERE l.id_autor = ?
                  AND l.status = ?
                  ORDER BY l.data_publicare DESC';
        return DB::getData($query, [$userId, 'publicata']);
    }

    // Returneaza date de la toate lectiile detinute de administratori de rang inferior fata de apelant
    public function getOtherManageableLessons($userId, $rank){
        $query = 'SELECT l.id AS id_lectie, l.titlu, l.status, l.dificultate, l.imagine_banner, 
                         c.nume as categorie, l.data_publicare, l.slug, t.id AS id_test,
                         id_autor, u.username
                  FROM lectii l
                  LEFT JOIN categorii c ON c.id = l.id_categorie
                  LEFT JOIN teste t ON l.id = t.id_lectie
                  JOIN utilizatori u ON l.id_autor = u.id
                  LEFT JOIN admin a ON u.id = a.id_utilizator
                  WHERE l.id_autor != ?
                  AND l.status = ?
                  AND coalesce(a.rank, 0) < ?
                  ORDER BY l.data_publicare DESC';
        return DB::getData($query, [$userId, 'publicata', $rank]);
    }


    // Functie pentru stergerea lectiilor
    public function deleteLesson($targetId){
        try{
            DB::beginTransaction();
            $query = 'DELETE FROM lectii
                    WHERE id = ?';
            
            DB::execute($query, [$targetId]);
            DB::commit();
        }
        catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        
    }
    // Functie pentru stergerea testelor
    public function deleteTest($testId){
        try{
            DB::beginTransaction();
            $query = 'DELETE FROM teste
                      WHERE id = ?';
            
            DB::execute($query, [$testId]);
            DB::commit();
        }
        catch(Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
        
    }



    // Returneaza date de la toate ciornele de lectie detinute de apelant.
    public function getDrafts($userId){
        $query = 'SELECT l.id as id_draft, l.titlu, l.dificultate, l.imagine_banner,
                         c.nume as categorie, l.data_publicare, t.id AS id_test
                  FROM lectii l
                  LEFT JOIN categorii c ON c.id = l.id_categorie
                  LEFT JOIN teste t ON l.id = t.id_lectie
                  WHERE l.id_autor = ? AND l.status = ?
                  ORDER BY l.data_publicare DESC';
        return DB::getData($query, [$userId, 'draft']);
    }
}