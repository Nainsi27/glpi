<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* pages/setup/authentication.html.twig */
class __TwigTemplate_154c1ef644873d6af9731a17c5c857f91eb1ee1f2f55fd68b6fa4ad5933a52f4 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 32
        yield "
<div class=\"container\">
   <div class=\"row justify-content-evenly\">
      <div class=\"col-12 col-xxl-4\">
         <div class=\"card\">
            <div class=\"card-header\">
               <h3>";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("External authentications"), "html", null, true);
        yield "</h3>
            </div>
            <div class=\"list-group list-group-flush\">
               ";
        // line 41
        if (Session::haveRight("config", Twig\Extension\CoreExtension::constant("UPDATE"))) {
            // line 42
            yield "                  <a class=\"list-group-item list-group-item-action\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/auth.settings.php"), "html", null, true);
            yield "\">
                     <i class=\"fa-fw ti ti-adjustments me-1\"></i>
                     <span>";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Setup"), "html", null, true);
            yield "</span>
                  </a>
               ";
        }
        // line 47
        yield "
               ";
        // line 48
        if (($context["can_use_ldap"] ?? null)) {
            // line 49
            yield "                  <a class=\"list-group-item list-group-item-action\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/authldap.php"), "html", null, true);
            yield "\">
                     <i class=\"fa-fw ";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("AuthLDAP::getIcon"), "html", null, true);
            yield " me-1\"></i>
                     <span>";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName("AuthLDAP"), "html", null, true);
            yield "</span>
                  </a>
               ";
        } else {
            // line 54
            yield "                  <div class=\"alert alert-important alert-warning m-3\">
                    <i class=\"fa-fw fa fa-exclamation-triangle me-2\"></i>
                    ";
            // line 56
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("The LDAP extension of your PHP parser isn’t installed"), "html", null, true);
            yield "
                  </div>
               ";
        }
        // line 59
        yield "
               <a class=\"list-group-item list-group-item-action\" href=\"";
        // line 60
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/authmail.php"), "html", null, true);
        yield "\">
                  <i class=\"fa-fw ";
        // line 61
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("AuthMail::getIcon"), "html", null, true);
        yield " me-1\"></i>
                  <span>";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName("AuthMail"), "html", null, true);
        yield "</span>
               </a>

               <a class=\"list-group-item list-group-item-action\" href=\"";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/auth.others.php"), "html", null, true);
        yield "\">
                  <i class=\"fa-fw ti ti-login me-1\"></i>
                  <span>";
        // line 67
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Others authentication methods"), "html", null, true);
        yield "</span>
               </a>
            </div>
         </div>
      </div>
   </div>
</div>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "pages/setup/authentication.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  118 => 67,  113 => 65,  107 => 62,  103 => 61,  99 => 60,  96 => 59,  90 => 56,  86 => 54,  80 => 51,  76 => 50,  71 => 49,  69 => 48,  66 => 47,  60 => 44,  54 => 42,  52 => 41,  46 => 38,  38 => 32,);
    }

    public function getSourceContext()
    {
        return new Source("", "pages/setup/authentication.html.twig", "D:\\nainsixampp\\xampp\\htdocs\\glpi\\templates\\pages\\setup\\authentication.html.twig");
    }
}
