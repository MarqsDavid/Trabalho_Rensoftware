<?php

class menuGestorHelper
{
    private static $iconePadrao = "<i class='mdi mdi-chevron-right'></i>";

    public static function gerarMenuGestor(array $configuracao)
    {
        $quantidadeOpcoesMenu = 0;
        $html = "
            <aside class='left-sidebar'>
                <div class='scroll-sidebar'>
                    <nav class='sidebar-nav'>
                        <ul id='sidebarnav'>
        ";

        foreach ($configuracao["principal"] as $indexMenu => $itemMenu)
        {
            if (!empty($itemMenu))
            {
                $itemMenu = self::validaArrayPagina($itemMenu);

                if (!empty($itemMenu["menu"]))
                {
                    $quantidadeOpcoesMenu++;
                    $classControlleLateral = ($quantidadeOpcoesMenu > 5) ? " controle_abertura_lateral" : "";
                    $icone = empty($itemMenu["icone"]) ? self::$iconePadrao : $itemMenu["icone"];
                    $html .= "
                        <li class='three-column{$classControlleLateral}'>
                            <a class='has-arrow' href='{$itemMenu[link]}' aria-expanded='false'>
                                {$icone}
                                <span class='hide-menu'>{$itemMenu[title]}</span>
                            </a>       
                            <ul aria-expanded='false' class='collapse'>
                    ";

                    foreach ($itemMenu["menu"] as $indexNivel2 => $itemNivel2)
                    {
                        if (!empty($itemNivel2["menu"]))
                        {
                            if (!empty($itemNivel2[title]))
                            {
                                $html .= "<li class='topico-mega-menu'><span>{$itemNivel2[title]}</span>";
                            }

                            foreach ($itemNivel2["menu"] as $indexNivel3 => $itemNivel3)
                            {
                                $icone = empty($itemNivel3["icone"]) ? self::$iconePadrao : $itemNivel3["icone"];
                                $html .= "
                                    <a href='{$itemNivel3[link]}' target='{$itemNivel3[target]}' class='py-1'>
                                        {$icone} {$itemNivel3[title]}
                                    </a>
                                ";
                            }

                            if (!empty($itemNivel2[title]))
                            {
                                $html .= "</li><!-- ./{$itemNivel2[title]} -->";
                            }
                        }
                    }

                    $html .= "
                            </ul>
                        </li><!-- ./{$itemMenu[title]} -->
                    ";
                }
            }
        }

        $html .= "
                        </ul>
                    </nav>
                </div>
            </aside>
        ";

        echo $html;
    }

    public static function gerarMenuGestorPagina(array $configuracao)
    {
        $quantidadeOpcoesMenu = 0;
        $html = "";

        foreach ($configuracao["principal"] as $indexMenu => $itemMenu)
        {
            if (!empty($itemMenu))
            {
                $itemMenu = self::validaArrayPagina($itemMenu);

                if (!empty($itemMenu["menu"]))
                {
                    $quantidadeOpcoesMenu++;
                   
                    $icone = empty($itemMenu["icone"]) ? self::$iconePadrao : $itemMenu["icone"];
                    $html .= "<ul class='listaMenu'>";

                    foreach ($itemMenu["menu"] as $indexNivel2 => $itemNivel2)
                    {
                        if (!empty($itemNivel2["menu"]))
                        {
                            if (!empty($itemNivel2[title]))
                            {
                                $html .= "<li class=''><span>{$itemNivel2[title]}</span>";
                            }

                            foreach ($itemNivel2["menu"] as $indexNivel3 => $itemNivel3)
                            {
                                $icone = empty($itemNivel3["icone"]) ? self::$iconePadrao : $itemNivel3["icone"];
                                $html .= "
                                    <a  href='{$itemNivel3[link]}' target='{$itemNivel3[target]}' class='py-1 listaMenuItem'>
                                        {$icone} {$itemNivel3[title]}
                                    </a>
                                ";
                            }

                            if (!empty($itemNivel2[title]))
                            {
                                $html .= "</li><!-- ./{$itemNivel2[title]} -->";
                            }
                        }
                    }

                    $html .= "</ul>";
                }
            }
        }

        echo $html;
    }

    private static function validaArrayPagina(array $arrayConfiguracaoMenu)
    {
        if ($_SESSION['dataEntidade'][0]["codigoFuncionario"] == "1")
        {
            return $arrayConfiguracaoMenu;
        }

        $paginaPermitidaMenu = [];

        foreach ($arrayConfiguracaoMenu["menu"] as $index => $item)
        {
            $menu = $item;
            $menu["menu"] = [];

            foreach ($item["menu"] as $id => $it)
            {
                if (self::verificaPermissaoPagina($it["codigo"]))
                {
                    array_push($menu["menu"], $it);
                }
            }

            if (!empty($menu["menu"]))
            {
                $paginaPermitidaMenu["title"] = $arrayConfiguracaoMenu["title"];
                $paginaPermitidaMenu["link"] = $arrayConfiguracaoMenu["link"];
                $paginaPermitidaMenu["icone"] = $arrayConfiguracaoMenu["icone"];
                $paginaPermitidaMenu["menu"][] = $menu;
            }
        }

        return $paginaPermitidaMenu;
    }

    private static function verificaPermissaoPagina($codigoPagina)
    {
        if (!empty($_SESSION['dataPermissoes']))
        {
            $codigoPaginasPermitidas = array_filter($_SESSION['dataPermissoes'], function ($item) use ($codigoPagina)
            {
                return ($item["codigo"] == $codigoPagina) ? $item : null;
            });

            return empty($codigoPaginasPermitidas) ? false : true;
        }

        return false;
    }
}