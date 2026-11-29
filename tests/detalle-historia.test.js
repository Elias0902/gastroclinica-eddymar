const {test} = require('node:test');
const assert = require('node:assert/strict');
const {readFileSync} = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

test('abre historia en modal, muestra atención completa y permite exportar con identidad correcta', async () => {
  let opened = 0;
  const nodes = {
    'clinic-patient-dialog': {showModal() {opened++;}},
    'clinic-patient-content': {textContent:'',innerHTML:''},
    'clinic-patient-title': {textContent:''},
  };
  const data = {paciente:{id_persona:7,nombres:'Paciente',apellidos:'Prueba',fecha_nacimiento:'1965-08-21',edad:61,numero_historia:'PRUEBA',ocupacion:'Docente',sexo:'femenino',direccion:'Dirección de prueba'},consultas:[{id_consulta:4,fecha_atencion:'2026-11-23 09:30:00',referido_por:'Remitente de prueba',examen_fisico:'Examen físico de prueba',antecedentes_ginecologicos:'Antecedentes G',antecedentes_obstetricos:'Antecedentes O',partos:0,motivo:'Motivo de prueba',diagnostico_clinico:'Diagnóstico de prueba',recomendaciones:'Recomendaciones de prueba',proxima_cita:'2026-12-23 10:00:00',notas:'<script>malicioso</script>',estudios:[{id_estudio:1,nombre:'Transvaginal',observaciones:'Hallazgo de prueba'}]}]};
  const listeners = {};
  const document = {getElementById:id=>nodes[id]||null,querySelector:()=>null,querySelectorAll:()=>[],addEventListener:(event,fn)=>{listeners[event]=fn;}};
  vm.runInNewContext(readFileSync(path.join(__dirname,'../assets/js/detalle-clinico.js'),'utf8'), {document,location:{search:'?detalle=7'},URLSearchParams,fetch:async()=>({ok:true,json:async()=>({status:true,data})})});
  listeners.DOMContentLoaded();
  await new Promise(setImmediate);
  assert.equal(opened,1);
  const html=nodes['clinic-patient-content'].innerHTML;
  for (const expected of ['Exportar historia a PDF','action=pdf&id=7','61 años / 1965','Docente','Remitente de prueba','Examen físico de prueba','Antecedentes G','Antecedentes O','Diagnóstico de prueba','Recomendaciones de prueba','23/12/2026 10:00','Hallazgo de prueba','consultas&editar=4']) assert.ok(html.includes(expected), expected);
  assert.ok(!html.includes('<script>'));
  assert.ok(html.includes('&lt;script&gt;'));
});
