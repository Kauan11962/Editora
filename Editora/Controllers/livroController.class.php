<?php 
class livroController
{
    public function catalogo()
    {
        $opcoes = array("uri" => "http://localhost", "location" => "http://localhost/Editora/services/EditoraSOAP.class.php");

        $cliente = new soapClient(null, $opcoes);
        $retorno = json_decode($cliente->catalogo());

        if(is_array($retorno))
        {
            require_once "Views/listar_livros.php";
        }
        else
        {
            echo $retorno;
        }
    }

    public function buscar_por_genero()
    {
        if (isset($_GET['valor'])) {
            $genero = $_GET['valor'];

            $opcoes = array("uri" => "http://localhost", "location" => "http://localhost/Editora/services/EditoraSOAP.class.php");
            $cliente = new soapClient(null, $opcoes);
            $retorno = json_decode($cliente->buscar_livros_genero($genero));

            if (is_array($retorno)) {
                require_once "Views/listar_livros.php";
            } else {
                echo "Erro ao buscar livros por gênero.";
            }
        }
    }

    public function buscar_por_ano()
    {
        if (isset($_GET['valor'])) {
            $ano = $_GET['valor'];

            $opcoes = array("uri" => "http://localhost", "location" => "http://localhost/Editora/services/EditoraSOAP.class.php");
            $cliente = new soapClient(null, $opcoes);
            $retorno = json_decode($cliente->buscar_livros_ano($ano));

            if (is_array($retorno)) {
                require_once "Views/listar_livros.php";
            } else {
                echo "Erro ao buscar livros por ano.";
            }
        }
    }
}
?>
