<?php
// Lê um campo de texto. Um campo ausente ou enviado como array vira texto vazio.
function campo($nome, $aparar = true) {
    if (!isset($_POST[$nome]) || !is_string($_POST[$nome])) {
        return '';
    }
    if ($aparar) {
        return trim($_POST[$nome]);
    }
    return $_POST[$nome];
}

// checkdate também recusa datas impossíveis, como 31 de fevereiro.
function dataValida($data) {
    if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $data)) {
        return false;
    }
    $partes = explode('-', $data);
    return checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0]);
}
