
<?php
require_once 'config.php';

class AuthHelper {


    
    public function createToken($user) {
        
        $header = array(
            'alg' => 'HS256',
            'typ' => 'JWT'
        );
        
        
        $payload = array(
            'sub' => $user->ID_usuario,
            'name' => $user->nombre_usuario,
            'iat' => time(),
            'exp' => time() + JWT_EXP 
        );

        
        $header_encoded = $this->base64url_encode(json_encode($header));
        $payload_encoded = $this->base64url_encode(json_encode($payload));

        $signature = hash_hmac('SHA256', "$header_encoded.$payload_encoded", JWT_SECRET, true);
        $signature_encoded = $this->base64url_encode($signature);

        
        $token = "$header_encoded.$payload_encoded.$signature_encoded";
        
        return $token;
    }

    
    public function getUser() {
        
        $auth = $this->getAuthHeader();
        if (!$auth) {
            return null;
        }

        
        $auth = explode(" ", $auth);
        if (count($auth) != 2 || $auth[0] != "Bearer") {
            return null;
        }
        $token = $auth[1];

        
        $parts = explode(".", $token);
        if (count($parts) != 3) {
            return null;
        }
        
        $header = $parts[0];
        $payload = $parts[1];
        $signature = $parts[2];

        $valid_signature = hash_hmac('SHA256', "$header.$payload", JWT_SECRET, true);
        $valid_signature_encoded = $this->base64url_encode($valid_signature);

        if ($signature != $valid_signature_encoded) {
            return null;
        }

        
        $payload_data = json_decode(base64_decode($payload));
        if ($payload_data->exp < time()) {
            return null; // El token expiró
        }

        return $payload_data;
    }
    
    private function getAuthHeader() {
        $header = "";
        if (isset($_SERVER['Authorization']))
            $header = $_SERVER['Authorization'];
        elseif (isset($_SERVER['HTTP_AUTHORIZATION']))
            $header = $_SERVER['HTTP_AUTHORIZATION'];
        elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();

            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            if (isset($requestHeaders['Authorization'])) {
                $header = $requestHeaders['Authorization'];
            }
        }
        return $header;
    }

    private function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
?>
