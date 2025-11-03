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

/* pages/setup/setup_notifications.html.twig */
class __TwigTemplate_3d5d8accd12322626100abdf51ee06f1d9a69e54b4c8fbe9e8f3edb3f08f7a93 extends Template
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
        if ((($context["can_update_config"] ?? null) || ($context["has_active_mode"] ?? null))) {
            // line 34
            yield "   <div class=\"container\">
      <div class=\"row justify-content-evenly\">
      ";
            // line 36
            if (($context["can_update_config"] ?? null)) {
                // line 37
                yield "         <div class=\"card col-12 col-lg-5\">
            <form method=\"POST\" action=\"";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("/front/setup.notification.php"), "html", null, true);
                yield "\" data-submit-once>
               <div class=\"card-header\">
                  <h3>";
                // line 40
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Notifications configuration"), "html", null, true);
                yield "</h3>
               </div>

               ";
                // line 43
                if ((($context["use_notifications"] ?? null) &&  !($context["has_active_mode"] ?? null))) {
                    // line 44
                    yield "                  <div class=\"alert alert-important alert-warning m-3\">
                     <i class=\"fa fa-exclamation-triangle me-2\"></i>
                     ";
                    // line 46
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("You must enable at least one notification mode."), "html", null, true);
                    yield "
                  </div>
               ";
                }
                // line 49
                yield "
               <ul class=\"list-group list-group-flush\">
                  <li class=\"list-group-item\">
                     <div class=\"form-check form-switch\">
                        <input name=\"use_notifications\" type=\"hidden\" value=\"0\" />
                        <input name=\"use_notifications\" id=\"use_notifications\"
                              class=\"form-check-input\" type=\"checkbox\" value=\"1\"
                              ";
                // line 56
                yield ((($context["use_notifications"] ?? null)) ? ("checked=\"checked\"") : (""));
                yield " />
                        <label class=\"form-check-label\" for=\"use_notifications\">
                           ";
                // line 58
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Enable followup"), "html", null, true);
                yield "
                        </label>
                     </div>
                  </li>
                  ";
                // line 62
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["modes"] ?? null));
                foreach ($context['_seq'] as $context["mode_key"] => $context["mode"]) {
                    // line 63
                    yield "                     ";
                    $context["mode_disabled"] =  !($context["use_notifications"] ?? null);
                    // line 64
                    yield "                     <li class=\"list-group-item ";
                    yield ((($context["mode_disabled"] ?? null)) ? ("disabled") : (""));
                    yield "\">
                        <div class=\"form-check form-switch\">
                           <input name=\"notifications_";
                    // line 66
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mode_key"], "html", null, true);
                    yield "\" type=\"hidden\" value=\"0\" />
                           <input name=\"notifications_";
                    // line 67
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mode_key"], "html", null, true);
                    yield "\" id=\"notifications_";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mode_key"], "html", null, true);
                    yield "\"
                                 class=\"form-check-input\" type=\"checkbox\" value=\"1\"
                                 ";
                    // line 69
                    yield (((($__internal_compile_0 = $context["mode"]) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["is_active"] ?? null) : null)) ? ("checked=\"checked\"") : (""));
                    yield "
                                 ";
                    // line 70
                    yield ((($context["mode_disabled"] ?? null)) ? ("disabled") : (""));
                    yield " />
                           <label class=\"form-check-label\" for=\"notifications_";
                    // line 71
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["mode_key"], "html", null, true);
                    yield "\">
                              ";
                    // line 72
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_1 = $context["mode"]) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["label"] ?? null) : null), "html", null, true);
                    yield "
                           </label>
                        </div>
                     </li>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['mode_key'], $context['mode'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 77
                yield "               </ul>

               <div class=\"card-footer\">
                  <button type=\"submit\" class=\"btn btn-primary\">
                     <i class=\"far fa-save\"></i>
                     <span>";
                // line 82
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Save"), "html", null, true);
                yield "</span>
                  </button>
               </div>

               <input type=\"hidden\" name=\"_glpi_csrf_token\" value=\"";
                // line 86
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Session::getNewCSRFToken(), "html", null, true);
                yield "\" />
            </form>
         </div>
      ";
            }
            // line 90
            yield "
      ";
            // line 91
            if ((($context["use_notifications"] ?? null) && ($context["has_active_mode"] ?? null))) {
                // line 92
                yield "         <div class=\"card col-12 col-lg-5 mt-4 mt-lg-0\">
            <div class=\"card-header\">
               <h3>";
                // line 94
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Notification", "Notifications", Session::getPluralNumber()), "html", null, true);
                yield "</h3>
            </div>

            <div class=\"list-group list-group-flush\">
               ";
                // line 98
                if (Session::haveRight("config", Twig\Extension\CoreExtension::constant("READ"))) {
                    // line 99
                    yield "                  <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/notificationtemplate.php"), "html", null, true);
                    yield "\" class=\"list-group-item list-group-item-action\">
                     <i class=\"fa-fw ti ti-template\"></i>
                     <span>";
                    // line 101
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Notification template", "Notification templates", Session::getPluralNumber()), "html", null, true);
                    yield "</span>
                  </a>
               ";
                }
                // line 104
                yield "
               ";
                // line 105
                if (Session::haveRight("notification", Twig\Extension\CoreExtension::constant("READ"))) {
                    // line 106
                    yield "                  <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("front/notification.php"), "html", null, true);
                    yield "\" class=\"list-group-item list-group-item-action\">
                     <i class=\"fa-fw ti ti-bell \"></i>
                     <span>";
                    // line 108
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(_n("Notification", "Notifications", Session::getPluralNumber()), "html", null, true);
                    yield "</span>
                  </a>
               ";
                } else {
                    // line 111
                    yield "                  <div class=\"list-group-item\">
                     <div class=\"alert alert-important alert-warning m-3\">
                        <i class=\"fa-fw ti ti-alert-triangle me-2\"></i>
                        ";
                    // line 114
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Unable to configure notifications: please configure at least one followup type using the above configuration."), "html", null, true);
                    yield "
                     </div>
                  </div>
               ";
                }
                // line 118
                yield "
               ";
                // line 119
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["modes"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["mode"]) {
                    // line 120
                    yield "                  ";
                    if ((($context["can_update_config"] ?? null) && (($__internal_compile_2 = $context["mode"]) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["is_active"] ?? null) : null))) {
                        // line 121
                        yield "                     <a href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_3 = $context["mode"]) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["setting_url"] ?? null) : null), "html", null, true);
                        yield "\" class=\"list-group-item list-group-item-action\">
                        <i class=\"fa-fw ";
                        // line 122
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_4 = $context["mode"]) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["icon"] ?? null) : null), "html", null, true);
                        yield "\"></i>
                        <span>";
                        // line 123
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_5 = $context["mode"]) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["label_settings"] ?? null) : null), "html", null, true);
                        yield "</span>
                     </a>
                  ";
                    }
                    // line 126
                    yield "               ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['mode'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 127
                yield "            </div>

         </div
      ";
            }
            // line 131
            yield "      </div>
   </div>
";
        }
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "pages/setup/setup_notifications.html.twig";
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
        return array (  260 => 131,  254 => 127,  248 => 126,  242 => 123,  238 => 122,  233 => 121,  230 => 120,  226 => 119,  223 => 118,  216 => 114,  211 => 111,  205 => 108,  199 => 106,  197 => 105,  194 => 104,  188 => 101,  182 => 99,  180 => 98,  173 => 94,  169 => 92,  167 => 91,  164 => 90,  157 => 86,  150 => 82,  143 => 77,  132 => 72,  128 => 71,  124 => 70,  120 => 69,  113 => 67,  109 => 66,  103 => 64,  100 => 63,  96 => 62,  89 => 58,  84 => 56,  75 => 49,  69 => 46,  65 => 44,  63 => 43,  57 => 40,  52 => 38,  49 => 37,  47 => 36,  43 => 34,  41 => 33,  38 => 32,);
    }

    public function getSourceContext()
    {
        return new Source("", "pages/setup/setup_notifications.html.twig", "D:\\nainsixampp\\xampp\\htdocs\\glpi\\templates\\pages\\setup\\setup_notifications.html.twig");
    }
}
