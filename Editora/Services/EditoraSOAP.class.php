<?php
require_once "../Models/Conexao.class.php";
require_once "../Models/livroDAO.class.php";

$opcao = array("uri"=>"http://localhost");
$server = new soapServer(null, $opcao);

class editoraSOAP
{
    public function catalogo()
    {
        $livroDAO = new livroDAO();
        $retorno = $livroDAO->buscar_todos();
        return json_encode($retorno);
    }

    public function buscar_livros_genero($descritivo)
    {
        $livroDAO = new livroDAO();
        $retorno = $livroDAO->buscar_por_genero($descritivo);
        return json_encode($retorno);
    }

    public function buscar_livros_ano($ano)
    {
        $livroDAO = new livroDAO();
        $retorno = $livroDAO->buscar_por_ano($ano);
        return json_encode($retorno);
    }
}

$server->setObject(new editoraSOAP());
$server->handle();
