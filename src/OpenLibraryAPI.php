<?php

namespace Usuario\BiblioteKaPhp;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class OpenLibraryAPI
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://openlibrary.org/',
        ]);
    }

    /**
     * Busca libros en la API de Open Library.
     * @param string $query El término de búsqueda.
     * @return array Los resultados de la búsqueda o un array vacío si falla.
     */
    public function searchBooks(string $query): array
    {
        try {
            $response = $this->client->get('search.json', [
                'query' => [
                    'q' => urlencode($query)
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return $data['docs'] ?? [];
        } catch (GuzzleException $e) {
            echo "Error al conectar con la API: " . $e->getMessage();
            return [];
        }
    }

    /**
     * Obtiene una lista de libros populares.
     * @param int $limit La cantidad de libros a obtener.
     * @return array
     */
    public function getPopularBooks(int $limit = 10): array
    {
        try {
            // Esta URL busca libros con la clasificación más alta (5 estrellas) y limita los resultados.
            $response = $this->client->get('search.json', [
                'query' => [
                    'q' => 'star_rating:5',
                    'limit' => $limit,
                    'has_fulltext' => 'true' // Para obtener resultados con más detalles
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['docs'] ?? [];
        } catch (GuzzleException $e) {
            error_log("Error al obtener libros populares: " . $e->getMessage());
            return [];
        }
    }
}