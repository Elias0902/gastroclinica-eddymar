const assert = require('node:assert/strict');
const { convertir, formatearPrecioDual, formatearPrecio, sumarUsd } = require('../api/PrecioDual.js');

assert.equal(convertir(25, 926.36), 23159);
assert.equal(formatearPrecioDual(25, 926.36), '25,00 USD = 25,00 × 926,36 Bs/$ = 23.159,00 Bs');
assert.equal(formatearPrecioDual(25, null), '25,00 USD · tasa no disponible');
assert.equal(convertir(0.01, 926.36), 9.26);
assert.equal(convertir(sumarUsd([10.005, 10.005]), 926.36), convertir(20.01, 926.36));
assert.equal(formatearPrecio(25, 926.36, 'USD'), '25 USD');
assert.equal(formatearPrecio(25, 926.36, 'VES'), '23.159,00 Bs');
assert.equal(formatearPrecio(25.5, 926.36, 'USD'), '25,5 USD');
assert.equal(formatearPrecio(25, null, 'VES'), '25 USD · tasa no disponible');
console.log('PrecioDual: 9 verificaciones correctas');
