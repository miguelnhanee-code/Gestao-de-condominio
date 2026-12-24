<?php
//descodifica os objectos (enviados pela requisicao) em
//  json para script (convertendo em variaveis que php entende)
function decode($object)
{
    return json_decode($object);
}
//codifica os objectos de script para json
function encode($object)
{
    return json_encode($object);
}

//convert os objectos em script para xml
function xml($object)
{
    $xml = new SimpleXMLElement('<?xml version="1.0"?><kaya_hina></kaya_hina>');    
    array_to_xml($object, $xml);
    echo $xml->asXML();
}

function array_to_xml(array $data, SimpleXMLElement $xml)
{
    foreach ($data as $name => $value) {
        is_array($value) ? array_to_xml($value, $xml->addChild($name)) : $xml->addChild($name, $value);
    }
    return $xml;
}
//retorna mensagem no formato json
function msgReturn($msg, $val)
{
    $msg_json = array();
    $msg_json['id'] = $val;
    $msg_json['msg'] = $msg;
    return encode($msg_json);
}
