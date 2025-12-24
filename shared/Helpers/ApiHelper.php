<?php
/**
 * Helper pour les appels API vers tunza-api.
 * Gère les requêtes HTTP avec cURL.
 */

class ApiHelper {
    private static $baseUrl = 'http://localhost:8080/api/v1';

    /**
     * Effectue un appel GET vers l'API avec token JWT.
     * @param string $endpoint Endpoint relatif (ex: /patients)
     * @param array $params Paramètres de requête
     * @param string $token Token JWT
     * @return array Réponse décodée JSON ou erreur
     */
    public static function get($endpoint, $params = [], $token = null) {
        $url = self::$baseUrl . $endpoint;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = ['Content-Type: application/json'];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    /**
     * Effectue un appel POST vers l'API avec token JWT.
     * @param string $endpoint Endpoint relatif
     * @param array $data Données à envoyer
     * @param string $token Token JWT
     * @return array Réponse
     */
    public static function post($endpoint, $data = [], $token = null) {
        $url = self::$baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = ['Content-Type: application/json'];
        if ($token) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $httpCode,
            'data' => json_decode($response, true)
        ];
    }

    // TODO: Ajouter put, delete si nécessaire
}
?>