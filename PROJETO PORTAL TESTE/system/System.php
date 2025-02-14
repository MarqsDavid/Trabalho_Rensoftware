<?php

class System
{
    private $_Url;
    private $_Explode;
    private $_Modulo;
    public $_Controller;
    public $_Action;
    public $_Params;

    public function __construct()
    {
        $this->SetUrl();
        $this->SetExplode();
        $this->SetController();
        $this->SetAction();
        $this->SetParams();
    }

    private function SetUrl()
    {
        $_GET['Url'] = (isset($_GET['Url']) ? $_GET['Url'] : 'index/index_action');
        $this->_Url = $_GET['Url'];
    }

    private function SetExplode()
    {
        $this->_Explode = explode('/', $this->_Url);

        if ($this->_Explode[0] == 'Gestor') 
        {
            unset($this->_Explode[0]);
            $this->_Explode = array_values($this->_Explode);
            $this->_Modulo = 'Gestor';
        } 
        else 
        {
            $this->_Modulo = null;
        }
    }

    private function SetController()
    {
        $this->_Controller = $this->_Explode[0];
    }

    private function SetAction()
    {
        $Ac = (!isset($this->_Explode[1]) || $this->_Explode[1] == null || $this->_Explode[1] == 'index' ? 'index_action' : $this->_Explode[1]);
        $this->_Action = $Ac;
    }

    private function SetParams()
    {
        unset($this->_Explode[0], $this->_Explode[1]);

        if (end($this->_Explode) == null) 
        {
            array_pop($this->_Explode);
        }

        $i = 0;
        if (!empty($this->_Explode)) 
        {
            foreach ($this->_Explode as $Val) 
            {
                if ($i % 2 == 0)
                {
                    $Ind[] = $Val;
                } 
                else 
                {
                    $Value[] = $Val;
                }

                $i++;
            }
        } 
        else 
        {
            $Ind = array();
            $Value = array();
        }
            
        if (count($Ind) == count($Value) && !empty($Ind) && !empty($Value)) 
        {
            $this->_Params = array_combine($Ind, $Value);
        } 
        else 
        {
            $this->_Params = array();
        }
    }

    public function GetVersao()
    {
        $tipo      = Model::configuracao()['versaoSistema']['tipo'];
        $descricao = Model::configuracao()['versaoSistema']['descricao'];

        if ($tipo == 0) 
        {
            $ver = Model::configuracao()['versaoSistema']['descricao'];
        } 
        else 
        {
            $ver = null;
        }
                
        return $ver;
    }
        
    public function GetController($NomeController = null)
    {
        return $this->_Controller;
    }

    public function GetAction($NomeAction = null)
    {
        return $this->_Action;
    }

    public function GetParam($Name = null)
    {
        if ($Name != null) 
        {
            if (array_key_exists($Name, $this->_Params)) 
            {
                return $this->_Params[$Name];
            } 
            else 
            {
                return false;
            }
        } 
        else 
        {
            return $this->_Params;
        }
    }

    public function Run()
    {
        $controller_default_file = null;
        $Controller_Path        = CONTROLLERS.$this->_Controller.'Controller.php';
        $Controller_Path_gestor = CONTROLLERS_GESTOR.$this->_Controller.'Controller.php';

        if ($this->_Modulo == 'Gestor') 
        {
            if (file_exists($Controller_Path_gestor)) 
            {
                $controller_default_file = $Controller_Path_gestor;
            } 
            else 
            {
                print_r($this->_Controller." Não existe");
                http_response_code(404);
            }
        } 
        else 
        {
            if (file_exists($Controller_Path)) 
            {
                $controller_default_file = $Controller_Path;
            } 
            else 
            {
                $Red = new redirectorHelper();
                $Red->goToController('/login');
            }
        }

        require_once($controller_default_file);
        $App = new $this->_Controller();
            
        if (!method_exists($App, $this->_Action)) 
        {
            $Red = new redirectorHelper();
            print_r("Action não encontrado");
        }
            
        $Action = $this->_Action;
        $App->init();
        $App->$Action();
    }
}
