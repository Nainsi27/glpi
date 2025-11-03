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

/* components/form/link_existing_or_new.html.twig */
class __TwigTemplate_71c3ce6d7022b9884f95de60f2965823b7a7d176a7f61ddfb5b15edf5a41e7c3 extends Template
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
";
        // line 33
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "components/form/link_existing_or_new.html.twig", 33)->unwrap();
        // line 34
        yield "
";
        // line 35
        $context["rand"] = ((array_key_exists("rand", $context)) ? (Twig\Extension\CoreExtension::default(($context["rand"] ?? null), Twig\Extension\CoreExtension::random($this->env->getCharset()))) : (Twig\Extension\CoreExtension::random($this->env->getCharset())));
        // line 36
        yield "<div class=\"firstbloc\">
   <form id=\"";
        // line 37
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["link_itemtype"] ?? null)) . "_form") . ($context["rand"] ?? null)), "html", null, true);
        yield "\" name=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((Twig\Extension\CoreExtension::lower($this->env->getCharset(), ($context["link_itemtype"] ?? null)) . "_form") . ($context["rand"] ?? null)), "html", null, true);
        yield "\" method=\"post\" action=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeFormPath(($context["link_itemtype"] ?? null)), "html", null, true);
        yield "\">
      ";
        // line 38
        yield CoreExtension::callMacro($macros["fields"], "macro_largeTitle", [Twig\Extension\CoreExtension::sprintf(__("Add a %s"), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName(($context["target_itemtype"] ?? null)))], 38, $context, $this->getSourceContext());
        yield "
      ";
        // line 39
        yield CoreExtension::callMacro($macros["fields"], "macro_hiddenField", [$this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeForeignKey(($context["source_itemtype"] ?? null)), ($context["source_items_id"] ?? null), "", ["no_label" => true]], 39, $context, $this->getSourceContext());
        // line 41
        yield "
      ";
        // line 42
        $context["primary_dropdown_itemtype"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["dropdown_options"] ?? null), "itemtype", [], "array", true, true, false, 42)) ? (Twig\Extension\CoreExtension::default((($__internal_compile_0 = ($context["dropdown_options"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["itemtype"] ?? null) : null), ($context["target_itemtype"] ?? null))) : (($context["target_itemtype"] ?? null)));
        // line 43
        yield "      <div class=\"d-flex\">
         <div class=\"col-auto\">
            ";
        // line 45
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", [($context["primary_dropdown_itemtype"] ?? null), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeForeignKey(($context["primary_dropdown_itemtype"] ?? null)), "", "", Twig\Extension\CoreExtension::merge(["no_label" => true, "field_class" => "", "rand" =>         // line 48
($context["rand"] ?? null)],         // line 49
($context["dropdown_options"] ?? null))], 45, $context, $this->getSourceContext());
        yield "
            ";
        // line 50
        if (array_key_exists("ajax_dropdown", $context)) {
            // line 51
            yield "               ";
            $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("Ajax::updateItemOnSelectEvent", [(($__internal_compile_1 =             // line 52
($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["toobserve"] ?? null) : null), (($__internal_compile_2 = (($__internal_compile_3 =             // line 53
($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["toupdate"] ?? null) : null)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["id"] ?? null) : null), (($__internal_compile_4 =             // line 54
($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["url"] ?? null) : null), (($__internal_compile_5 =             // line 55
($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["params"] ?? null) : null)]);
            // line 57
            yield "            ";
        }
        // line 58
        yield "            ";
        if (array_key_exists("ajax_dropdown", $context)) {
            // line 59
            yield "               <span id=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_6 = (($__internal_compile_7 = ($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7["toupdate"] ?? null) : null)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["id"] ?? null) : null), "html", null, true);
            yield "\">
                  ";
            // line 60
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", [(($__internal_compile_8 = (($__internal_compile_9 = ($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_9) || $__internal_compile_9 instanceof ArrayAccess ? ($__internal_compile_9["toupdate"] ?? null) : null)) && is_array($__internal_compile_8) || $__internal_compile_8 instanceof ArrayAccess ? ($__internal_compile_8["itemtype"] ?? null) : null), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeForeignKey((($__internal_compile_10 = (($__internal_compile_11 = ($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_11) || $__internal_compile_11 instanceof ArrayAccess ? ($__internal_compile_11["toupdate"] ?? null) : null)) && is_array($__internal_compile_10) || $__internal_compile_10 instanceof ArrayAccess ? ($__internal_compile_10["itemtype"] ?? null) : null)), "", "", Twig\Extension\CoreExtension::merge(["no_label" => true, "field_class" => "", "rand" =>             // line 63
($context["rand"] ?? null)], (($__internal_compile_12 = (($__internal_compile_13 =             // line 64
($context["ajax_dropdown"] ?? null)) && is_array($__internal_compile_13) || $__internal_compile_13 instanceof ArrayAccess ? ($__internal_compile_13["toupdate"] ?? null) : null)) && is_array($__internal_compile_12) || $__internal_compile_12 instanceof ArrayAccess ? ($__internal_compile_12["params"] ?? null) : null))], 60, $context, $this->getSourceContext());
            yield "
               </span>
            ";
        }
        // line 67
        yield "         </div>
         <div class=\"col-auto\">
            <button class=\"btn btn-primary ms-1\" type=\"submit\" name=\"add\">
               <i class=\"ti ti-link\"></i>
               <span>";
        // line 71
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_x("button", "Add"), "html", null, true);
        yield "</span>
            </button>
         </div>
         <div class=\"col-auto ms-4\">
            ";
        // line 75
        if (($context["create_link"] ?? null)) {
            // line 76
            yield "               ";
            $context["target_form_path"] = (((($this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeFormPath(($context["target_itemtype"] ?? null)) . "?_") . $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeForeignKey(($context["source_itemtype"] ?? null))) . "=") . ($context["source_items_id"] ?? null));
            // line 77
            yield "               ";
            $context["create_url"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["create_link"] ?? null), "url", [], "array", true, true, false, 77)) ? ((($__internal_compile_14 = ($context["create_link"] ?? null)) && is_array($__internal_compile_14) || $__internal_compile_14 instanceof ArrayAccess ? ($__internal_compile_14["url"] ?? null) : null)) : (($context["target_form_path"] ?? null)));
            // line 78
            yield "               <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["create_url"] ?? null), "html", null, true);
            yield "\" class=\"btn btn-primary\">
                  <i class=\"ti ti-plus\"></i>
                  <span>";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf(__("Create a %1\$s from this %2\$s"), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName(($context["target_itemtype"] ?? null)), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName(($context["source_itemtype"] ?? null))), "html", null, true);
            yield "</span>
               </a>
            ";
        }
        // line 83
        yield "         </div>
      </div>
      ";
        // line 85
        yield CoreExtension::callMacro($macros["fields"], "macro_hiddenField", ["_glpi_csrf_token", Session::getNewCSRFToken()], 85, $context, $this->getSourceContext());
        yield "
   </form>
</div>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "components/form/link_existing_or_new.html.twig";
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
        return array (  145 => 85,  141 => 83,  135 => 80,  129 => 78,  126 => 77,  123 => 76,  121 => 75,  114 => 71,  108 => 67,  102 => 64,  101 => 63,  100 => 60,  95 => 59,  92 => 58,  89 => 57,  87 => 55,  86 => 54,  85 => 53,  84 => 52,  82 => 51,  80 => 50,  76 => 49,  75 => 48,  74 => 45,  70 => 43,  68 => 42,  65 => 41,  63 => 39,  59 => 38,  51 => 37,  48 => 36,  46 => 35,  43 => 34,  41 => 33,  38 => 32,);
    }

    public function getSourceContext()
    {
        return new Source("", "components/form/link_existing_or_new.html.twig", "D:\\nainsixampp\\xampp\\htdocs\\glpi\\templates\\components\\form\\link_existing_or_new.html.twig");
    }
}
