<?php

class LikeRepository extends Db 
{
    public static function addLike($user_id, $post_id)
    {

        $sql = self::getInstance()->prepare(
            "INSERT INTO likes (user_id, post_id) VALUES (:user_id, :post_id)"
        );

        $sql->execute([
            "user_id" => $user_id,
            "post_id" => $post_id
           

        ]);
    }
}