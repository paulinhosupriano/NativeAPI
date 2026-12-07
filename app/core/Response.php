<?php
namespace Core;

class Response
{

    /**
     * Retorno JSON padronizado.
     */
    /**
     * Retorno JSON padronizado.
     */
    public static function json(
        bool $success,
        string $message = '',
        mixed $data = null,
        int $statusCode = 200,
        mixed $errors = null
    ): void {

        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        try {

            // Evita duplicação da estrutura.
            if (
                is_array($data)
                && isset($data['success'], $data['message'])
                && array_key_exists('records', $data)
                && array_key_exists('errors', $data)
            ) {
                $response = $data;
            } else {
                $response = self::get(
                    $success,
                    $message,
                    $data,
                    $errors
                );
            }

            echo json_encode(
                $response,
                JSON_THROW_ON_ERROR
                 | JSON_UNESCAPED_UNICODE
                 | JSON_UNESCAPED_SLASHES
            );

        } catch (\JsonException $e) {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Erro ao gerar resposta JSON.',
                'records' => null,
                'errors'  => null,
            ]);
        }

        exit;
    }

    /**
     * Retorno toArray padronizado.
     * @param bool $success
     * @param string $message
     * @param mixed $data
     * @param int $statusCode default 200
     * @param mixed $errors
     */
    public static function get(
        bool $success,
        string $message = '',
        mixed $data = null,
        mixed $errors = null
    ): array {

        return [
            'success' => $success,
            'message' => $message,
            'records' => $data,
            'errors'  => $errors,
        ];
    }

    /**
     * Resposta de sucesso em JSON.
     */
    public static function success(
        mixed $data = null,
        string $message = 'Operação realizada com sucesso.',
        int $statusCode = 200
    ): void {

        self::json(
            true,
            $message,
            $data,
            $statusCode
        );
    }

    /**
     * Resposta de erro em JSON.
     */
    public static function error(
        string $message = 'Ocorreu um erro.',
        int $statusCode = 400,
        mixed $errors = null
    ): void {

        // Se errors já contém uma resposta padronizada,
        // utiliza essa estrutura sem duplicar as chaves.
        if (
            is_array($errors)
            && isset($errors['success'], $errors['message'])
            && array_key_exists('records', $errors)
            && array_key_exists('errors', $errors)
        ) {

            self::json(
                false,
                $message,
                $errors,
                $statusCode
            );

        }

        self::json(
            false,
            $message,
            null,
            $statusCode,
            $errors
        );
    }

}
