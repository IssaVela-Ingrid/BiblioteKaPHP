<?php

function searchBooks($query) {
    $url = "https://openlibrary.org/search.json?q={$query}";
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Deshabilita la verificación de certificados SSL
    // Nota: Esto solo es una solución temporal de desarrollo, no para producción
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo 'Error al conectar con la API: ' . curl_error($ch);
        return [];
    }

    curl_close($ch);

    $data = json_decode($response, true);
    $books = [];

    if (isset($data['docs'])) {
        foreach ($data['docs'] as $doc) {
            $books[] = [
                'title' => $doc['title'] ?? 'Título no disponible',
                'author' => implode(', ', $doc['author_name'] ?? ['Autor no disponible']),
            ];
        }
    }
    return $books;
}
?>