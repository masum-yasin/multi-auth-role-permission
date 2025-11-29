<?php

namespace App\Helper;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use GuzzleHttp\Promise\Create;
use Mockery\Expectation;

class JWTToken
{
   public static function CreateToken($userEmail, $userID):string{
    $key = env('JWT_KEY');
    $payload = [
        'iss' => 'laravel-token',
        'iat' => time(),
        'exp' => time()+ 60*60,
        'userEmail' => $userEmail,
        'userID' => $userID
      
    ];

   return  JWT::encode($payload, $key, 'HS256');
    }

    public static function VerifyToken($token): string|object
{
    if ($token == null) {
        return "Unauthorized"; // Early return if token is null
    }

    try {
        $key = env('JWT_KEY');
        $decode = JWT::decode($token, new Key($key, 'HS256'));
        return $decode;
    } catch (Exception $e) { 
        return "Unauthorized";
    }
}


     public static function CreateTokenForResetPassword($userEmail)
{
    $key = env('JWT_KEY');
    $payload = [
        'iss' => 'laravel-token',       // Issuer
        'iat' => time(),                // Issued at
        'exp' => time() + 60 * 5,       // Expires in 5 minutes
        'userEmail' => $userEmail ,
        // 'userID' => "0"     
    ];
    return JWT::encode($payload, $key, 'HS256');  // Fixed argument order
}
    
}
