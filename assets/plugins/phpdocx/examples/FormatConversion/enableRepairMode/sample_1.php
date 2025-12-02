<?php

require_once '../../../classes/CreateDocx.php';

$docx = new CreateDocx();

$docx->enableRepairMode();

$docx->embedHTML('
    <table border="1" width="80%">
      <tr>
        <td>11111</td>
        <td>22222</td>
        <td>33333</td>
        <td>44444</td>
        <td>55555</td>
      </tr>
      <tr>
        <td>66666</td>
        <td>77777</td>
        <td colspan="3">88888</td>
      </tr>
      
    </table>
');

$docx->createDocx('example_enableRepairMode_1');

//$docx->transformDocument('example_enableRepairMode_1.docx', 'example_enableRepairMode_1.pdf');