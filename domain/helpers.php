<?php

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

function requestFromFrontend(): bool
{
    $domain = request()->headers->get('referer') ?: request()->headers->get('origin');

    if (is_null($domain)) {
        return false;
    }

    $domain = Str::replaceFirst('https://', '', $domain);
    $domain = Str::replaceFirst('http://', '', $domain);
    $domain = Str::endsWith($domain, '/') ? $domain : "{$domain}/";

    $stateful = array_filter(config('sanctum.stateful', []));

    return Str::is(Collection::make($stateful)->map(fn($uri): string => trim((string) $uri) . '/*')->all(), $domain);
}

function isCPF($cpf = null)
{
    if (empty($cpf)) {
        return false;
    }

    $cpf = preg_replace('/[^\d]/', '', $cpf);
    $cpf = str_pad($cpf, 11, '0', STR_PAD_LEFT);

    if (strlen($cpf) != 11) {
        return false;
    }

    if (
        $cpf == '00000000000' || $cpf == '11111111111' || $cpf == '22222222222' ||
        $cpf == '33333333333' || $cpf == '44444444444' || $cpf == '55555555555' ||
        $cpf == '66666666666' || $cpf == '77777777777' || $cpf == '88888888888' ||
        $cpf == '99999999999'
    ) {
        return false;
    }

    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }

    return true;
}

/**
 * Valida um CNPJ alfanumérico conforme a regra da Receita Federal. Passa a valer a partir de Julho de 2026
 *
 * Remove caracteres não alfanuméricos, verifica a estrutura do CNPJ
 * e recalcula os dois dígitos verificadores para confirmar sua validade.
 *
 * @param string $cnpj CNPJ a ser validado.
 *
 * @return bool Retorna true se o CNPJ for válido; caso contrário, false.
 */
function isCNPJ($cnpj): bool
{
    $cnpj = strtoupper($cnpj);

    $cnpj = preg_replace('/[^A-Z0-9]/', '', $cnpj);

    if (strlen($cnpj) != 14) {
        return false;
    }

    if (!preg_match('/^[A-Z0-9]{12}[0-9]{2}$/', $cnpj)) {
        return false;
    }

    $base = substr($cnpj, 0, 12);

    $decimoTerceiroDigito = retornaDigitoVerificadorCNPJ($base);

    $decimoQuartoDigito = retornaDigitoVerificadorCNPJ($base . $decimoTerceiroDigito);

    return $cnpj === ($base . $decimoTerceiroDigito . $decimoQuartoDigito);
}

/**
 * Calcula um dígito verificador do CNPJ.
 *
 * Quando recebe os 12 primeiros caracteres do CNPJ, calcula o 13º dígito.
 * Quando recebe os 13 primeiros caracteres (incluindo o 13º dígito),
 * calcula o 14º dígito.
 *
 * O cálculo utiliza a tabela de pesos definida pela Receita Federal.
 *
 * @param string $valor Base utilizada no cálculo (12 ou 13 caracteres).
 *
 * @return int Dígito verificador calculado.
 */
function retornaDigitoVerificadorCNPJ($valor): int
{
    $lista_peso_digito_13 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    $lista_peso_digito_14 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    // Quando recebe o décimo segundo, usa a primeira lista de pesos e calcula o primeiro dígito verificador.
    // Quando recebe o décimo terceiro, usa a segunda lista de pesos e calcula o segundo dígito verificador.
    $pesos = strlen($valor) == 12 ? $lista_peso_digito_13 : $lista_peso_digito_14;

    $soma = 0;

    //  Calcula cada dígito, multiplica peso por valor da tabela ASCII.
    //  Soma cada o resultado de cada dígito.
    for ($i = 0; $i < strlen($valor); $i++) {
        $soma += retornaValorAscii($valor[$i]) * $pesos[$i];
    }

    //  Se o resto for igual a 1 ou 0, o dígito vefificador é o próprio 0
    //  Se o resto for maior que 2, o dígito verificador é 11 - resto
    $resto = $soma % 11;

    return $resto < 2
        ? 0
        : 11 - $resto;
}

/**
 * Converte um caractere alfanumérico para o valor utilizado
 * no algoritmo oficial do CNPJ.
 *
 * A Receita Federal utiliza o valor ASCII do caractere
 * subtraído de 48.
 *
 * Exemplos:
 * - '0' => 0
 * - '9' => 9
 * - ......
 * - 'A' => 17
 *
 * @param string $char Caractere a ser convertido.
 *
 * @return int Valor numérico utilizado no cálculo.
 */
function retornaValorAscii($char): int
{
    //  A receita usa os valores da tabela ASCII subtraindo 48
    return ord($char) - 48;
}


function digits($value)
{
    return preg_replace('/[^\d]/', '', $value);
}

function getFixtureJson(string $path, string $file, bool $decode = true): string | array
{
    $path = base_path() . "/tests/Fixtures/{$path}";

    $arquivo = file_get_contents("{$path}/{$file}.json");

    return $decode ? json_decode($arquivo, true) : $arquivo;
}

function mod($var, $var2)
{
    $result  = round((float)($var / $var2), 10);
    $iResult = (int)($result);

    return $result - $iResult;
}

function maskCpfCnpj(string $value): string
{
    //Remove all characters that are not digits
    $value = preg_replace('/\D/', '', $value);

    //CPF
    if (strlen((string) $value) === 11) {
        return substr((string) $value, 0, 3) . '.***.***-' . substr((string) $value, -2);
    }

    //CNPJ
    if (strlen((string) $value) === 14) {
        return substr((string) $value, 0, 2) . '.***.***/' . substr((string) $value, -6);
    }

    return '';
}

function toCpfCnpj(string $value): string
{
    $value = preg_replace('/\D/', '', $value);

    //CPF
    if (strlen((string) $value) === 11) {
        return substr((string) $value, 0, 3) . '.' . substr((string) $value, 3, 3) . '.' . substr((string) $value, 6, 3) . '-' . substr((string) $value, -2);
    }

    //CNPJ
    if (strlen((string) $value) === 14) {
        return substr((string) $value, 0, 2) . '.' . substr((string) $value, 2, 3) . '.' . substr((string) $value, 5, 3) . '/' . substr((string) $value, 8, 4) . '-' . substr((string) $value, -2);
    }

    return '';
}

function getRateDaily(float $monthRate): float
{
    $decimalRate = $monthRate / 100.0;
    $dailyRate   = pow(1 + $decimalRate, 1 / 30) - 1;

    return $dailyRate * 100.0;
}

function data($value)
{
    return date("d/m/Y", strtotime($value));
}

function setDate($value)
{
    if (trim($value) == '') {
        return null;
    }

    return \DateTime::createFromFormat('d/m/Y', trim($value))->format('Y-m-d');
}

