<?php

declare(strict_types=1);

use Hadder\NfseNacional\Danfse\EnumDecoder;

require_once __DIR__ . '/../src/Danfse/EnumDecoder.php';

// Domínio de opSimpNac em tiposSimples_v1.01.xsd.
foreach ([1 => 'Não optante', 2 => 'MEI', 3 => 'ME/EPP'] as $codigo => $esperado) {
    $rotulo = EnumDecoder::decode(EnumDecoder::OP_SIMP_NAC, (string) $codigo);
    if ($rotulo !== $esperado) {
        throw new RuntimeException("opSimpNac {$codigo}: esperado {$esperado}, obtido {$rotulo}");
    }
}
