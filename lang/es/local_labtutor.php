<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings of local_labtutor, es.
 *
 * @package    local_labtutor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibusy'] = 'La IA está ocupada con otros estudiantes. Aquí tiene una pista por reglas; vuelva a preguntar en un minuto.';
$string['aifailed'] = 'La IA no pudo responder en este momento.';
$string['aioff'] = 'La ayuda de IA no está disponible aquí.';
$string['aipolicy'] = 'Acepte primero la política de IA del sitio.';
$string['ask'] = 'Preguntar a {$a}';
$string['asking'] = '{$a} está pensando...';
$string['avatarlabel'] = 'Tutor {$a}';
$string['cachedef_requests'] = 'Solicitudes al tutor en la última hora';
$string['chip_check'] = '¿Qué revisar primero?';
$string['chip_error'] = 'Explicar el error';
$string['chip_example'] = 'Pequeño ejemplo de prueba';
$string['clear'] = 'Nueva conversación';
$string['close'] = 'Cerrar';
$string['compact'] = 'Botón compacto';
$string['courselimit'] = 'Solicitudes por curso y hora';
$string['courselimit_desc'] = 'Máximo de solicitudes de IA de todos los usuarios en un mismo curso en una hora (0: sin límite). Cada pista de IA llama al proveedor de IA del sitio y puede generar costes; configure límites por usuario y por curso.';
$string['courselimitreached'] = 'Este curso alcanzó el límite de {$a} pistas en la última hora. Inténtelo más tarde.';
$string['disclosure'] = 'Un tutor de IA inspirado en Nikola Tesla. Da pistas, no soluciones, y puede equivocarse.';
$string['disclosure_other'] = 'Un tutor de IA. Da pistas, no soluciones, y puede equivocarse.';
$string['disclosure_rules'] = 'Un tutor inspirado en Nikola Tesla. Da pistas basadas en reglas, sin IA, y puede equivocarse.';
$string['disclosure_rules_other'] = 'Un tutor que da pistas basadas en reglas, sin IA, y puede equivocarse.';
$string['dockleft'] = 'Mover a la izquierda';
$string['dockright'] = 'Mover a la derecha';
$string['emptywork'] = 'Escriba o construya algo primero y luego pida una pista.';
$string['enabled'] = 'Activar el tutor';
$string['enabled_desc'] = 'Muestra el personaje tutor en los laboratorios. En cuestionarios solo cuando el profesor activa pistas por pregunta. Desactivado por defecto.';
$string['eventhintrequested'] = 'Pista del tutor de laboratorio solicitada';
$string['expand'] = 'Expandir botón';
$string['fallback1'] = 'Lea el ejercicio de nuevo. ¿Qué debe hacer el programa y qué hace ahora? Dígalo en una frase.';
$string['fallback2'] = 'Ejecute el programa con un ejemplo muy pequeño y compare el resultado con lo esperado. El primer lugar donde difieren es el que debe revisar.';
$string['fallback3'] = 'Recorra el programa línea por línea con ese ejemplo pequeño y anote el valor de cada variable tras cada línea. La línea tras la cual un valor no es el esperado es la que debe cambiar.';
$string['followup'] = 'Hacer una pregunta de seguimiento';
$string['followup_placeholder'] = 'Haga una pregunta breve sobre esta pista...';
$string['labhint1'] = 'Lea el ejercicio de nuevo. ¿Cuál debe ser el resultado y qué tiene ahora? Dígalo en una frase.';
$string['labhint2'] = 'Cambie una sola cosa, mire qué ocurre y compárelo con lo que esperaba. La primera diferencia muestra el lugar que hay que mirar.';
$string['labhint3'] = 'Recorra su trabajo paso a paso desde el principio y, en cada paso, diga qué debe hacer y compruébelo. El primer paso que no es como esperaba es el que hay que cambiar.';
$string['labtutor:ask'] = 'Pedir una pista al tutor de laboratorio';
$string['levelbadge'] = 'Pista {$a->level} de {$a->max}';
$string['limit'] = 'Solicitudes por hora';
$string['limit_desc'] = 'Máximo de solicitudes de IA que un usuario puede hacer en una hora (0: sin límite).';
$string['limitreached'] = 'Ha pedido {$a} pistas en la última hora, el máximo permitido. Inténtelo más tarde.';
$string['listen'] = 'Escuchar';
$string['mode_ai'] = 'IA';
$string['mode_paused'] = 'En pausa';
$string['mode_rules'] = 'Reglas';
$string['morehelp'] = 'Más ayuda';
$string['name'] = 'Nombre del tutor';
$string['name_desc'] = 'El nombre mostrado en el botón del tutor y en el globo de diálogo.';
$string['openquiz'] = 'Las pistas de IA están en pausa mientras tenga un intento de cuestionario abierto sin pistas de IA. Termine el cuestionario "{$a}" para volver a usar la IA; mientras tanto, aquí tiene pistas por reglas.';
$string['parallel'] = 'Solicitudes de IA simultáneas';
$string['parallel_desc'] = 'Cuántas solicitudes de IA de todos los usuarios pueden ejecutarse a la vez (0: sin límite). Por encima del límite, el estudiante recibe enseguida una pista por reglas en lugar de esperar. Con un modelo de IA en su propio servidor indique aproximadamente 20 dividido entre los segundos que tarda una respuesta, por ejemplo 5; con un proveedor en la nube deje 0.';
$string['pluginname'] = 'Tutor de laboratorio';
$string['privacy:metadata:core_ai'] = 'El tutor de laboratorio no almacena datos propios. Cuando responde la IA del sitio, el ejercicio y el trabajo del estudiante se envían al proveedor de IA y la solicitud queda registrada en el subsistema de IA de Moodle.';
$string['runfirst'] = 'Ejecute primero el programa y luego vuelva a preguntarme. Cuando veo lo que muestra o qué error indica, mi pista es más precisa.';
$string['say_and'] = 'y';
$string['say_dec'] = 'menos menos';
$string['say_eq'] = 'es igual a';
$string['say_ge'] = 'es mayor o igual que';
$string['say_inc'] = 'más más';
$string['say_le'] = 'es menor o igual que';
$string['say_ne'] = 'es distinto de';
$string['say_or'] = 'o';
$string['send'] = 'Preguntar';
$string['speech'] = 'Leer respuestas en voz alta';
$string['speech_browser'] = 'Voz del navegador';
$string['speech_desc'] = 'Muestra un botón Escuchar debajo de cada respuesta del tutor. Usa la voz del navegador del estudiante; Si el navegador no tiene voz en serbio, lo lee una voz croata o bosnia; sin una voz adecuada, el botón se oculta. Algunos navegadores (por ejemplo, Edge) usan un servicio de voz en línea de su fabricante, por lo que el texto de la respuesta puede salir del dispositivo. Solo se lee la respuesta del tutor, nunca el trabajo del estudiante.';
$string['speech_off'] = 'Desactivado';
$string['speechrate'] = 'Velocidad de lectura: {$a}x';
$string['status'] = 'Estado';
$string['status_ai'] = 'Activo con proveedor de IA (la generación de texto está disponible).';
$string['status_coursehint'] = 'Configure proveedores en <a href="{$a}">Administración del sitio → General → IA</a>. El profesorado puede desactivar la IA por curso (Moodle 5.1+) u ocultar el tutor mediante el permiso <code>local/labtutor:ask</code>.';
$string['status_off'] = 'El tutor está desactivado.';
$string['status_rules'] = 'Activo solo en modo de reglas (no hay proveedor de IA de generación de texto habilitado o la IA está desactivada).';
$string['stoplisten'] = 'Detener';
$string['timeout'] = 'La IA tarda demasiado. Cambiando a pistas basadas en reglas.';
$string['typing'] = 'Pensando';
$string['useai'] = 'Usar la IA del sitio';
$string['useai_desc'] = 'Con un proveedor de IA del sitio (Administración del sitio, General, IA), el tutor responde sobre el trabajo del estudiante. Sin él o cuando está desactivado, solo da pistas basadas en reglas.';
$string['userules'] = 'Usar reglas';
