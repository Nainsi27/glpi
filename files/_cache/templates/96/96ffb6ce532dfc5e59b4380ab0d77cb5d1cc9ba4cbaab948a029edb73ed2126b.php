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

/* components/itilobject/selfservice.html.twig */
class __TwigTemplate_fd0b596bbd06bd06325475e26f694c47c5cea3d79e2d62145e6b0e4138d25277 extends Template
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
        $macros["fields"] = $this->macros["fields"] = $this->loadTemplate("components/form/fields_macros.html.twig", "components/itilobject/selfservice.html.twig", 33)->unwrap();
        // line 34
        yield "
";
        // line 35
        $context["rand"] = Twig\Extension\CoreExtension::random($this->env->getCharset());
        // line 36
        $context["base_field_options"] = ["is_horizontal" => false, "full_width" => true, "full_width_adapt_column" => false, "fields_template" =>         // line 40
($context["itiltemplate"] ?? null), "rand" =>         // line 41
($context["rand"] ?? null)];
        // line 43
        $context["right_field_options"] = Twig\Extension\CoreExtension::merge(($context["base_field_options"] ?? null), ["is_horizontal" => true, "label_class" => "col-lg-3", "input_class" => "col-lg-9"]);
        // line 48
        yield "
<div class=\"container-lg\">

    ";
        // line 51
        if ((($context["has_tickets_to_validate"] ?? null) &&  !Twig\Extension\CoreExtension::testEmpty(($context["url_validate"] ?? null)))) {
            // line 52
            yield "        <div class=\"alert alert-warning\" role=\"alert\">
            ";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("There are some tickets awaiting approval"), "html", null, true);
            yield " — <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["url_validate"] ?? null), "html", null, true);
            yield "\" class=\"alert-link\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("check it out!"), "html", null, true);
            yield "</a>
        </div>
    ";
        }
        // line 56
        yield "
   ";
        // line 57
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/itilobject/mainform_open.html.twig");
        yield "

   ";
        // line 59
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\PluginExtension']->callPluginHook(Twig\Extension\CoreExtension::constant("Glpi\\Plugin\\Hooks::PRE_ITEM_FORM"), ["item" => ($context["item"] ?? null), "options" => ($context["params"] ?? null)]), "html", null, true);
        yield "

   <div class=\"card\">
        <div class=\"card-header\">
            <h3 class=\"card-title\">
                ";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Describe the incident or request"), "html", null, true);
        yield "
            </h3>
        </div>

        <div class=\"card-body bg-secondary-lt pt-0\">
            ";
        // line 69
        if (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["delegating"] ?? null))) {
            // line 70
            yield "                <div class=\"row align-items-end w-100\">
                    <div class=\"col-sm-6\">

                        ";
            // line 73
            $context["actor_add_form"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 74
                yield "                            <div id=\"delegate_other";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\" class=\"card mt-2\">
                                <div class=\"card-body\">
                                    ";
                // line 76
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $this->extensions['Twig\Extra\String\StringExtension']->createUnicodeString(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "showActorAddFormOnCreate", [Twig\Extension\CoreExtension::constant("CommonITILActor::REQUESTER"),                 // line 78
($context["params"] ?? null)], "method", false, false, false, 76)), "truncate", [0], "method", false, false, false, 79), "html", null, true);
                // line 79
                yield "
                                </div>
                            </div>
                        ";
                return; yield '';
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 83
            yield "
                        ";
            // line 84
            yield CoreExtension::callMacro($macros["fields"], "macro_dropdownYesNo", ["nodelegate", (($__internal_compile_0 =             // line 86
($context["params"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0["nodelegate"] ?? null) : null), __("This ticket concerns me"), Twig\Extension\CoreExtension::merge(            // line 88
($context["base_field_options"] ?? null), ["add_field_html" =>             // line 89
($context["actor_add_form"] ?? null)])], 84, $context, $this->getSourceContext());
            // line 91
            yield "
                    </div>
                    <div class=\"col-sm-6 ";
            // line 93
            yield ((($this->extensions['Glpi\Application\View\Extension\ConfigExtension']->config("use_check_pref") && (($__internal_compile_1 = ($context["params"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1["nodelegate"] ?? null) : null))) ? ("") : ("d-none"));
            yield "\" id=\"user-info";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
            yield "-block\">
                        ";
            // line 94
            $context["personal_information"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 95
                yield "                        <div class=\"d-inline-flex\">
                            <div class=\"card mb-0\" id=\"user-info";
                // line 96
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\">
                                <div class=\"card-body\">
                                    ";
                // line 98
                $context["user"] = $this->extensions['Glpi\Application\View\Extension\SessionExtension']->getCurrentUser();
                // line 99
                yield "                                    ";
                $context["user_fields"] = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "fields", [], "any", false, false, false, 99);
                // line 100
                yield "                                    ";
                $context["user_fields"] = Twig\Extension\CoreExtension::merge(($context["user_fields"] ?? null), ["user_name" => $this->extensions['Glpi\Application\View\Extension\DataHelpersExtension']->getVerbatimValue(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getFriendlyName", [], "method", false, false, false, 100))]);
                // line 101
                yield "                                    ";
                $context["user_fields"] = Twig\Extension\CoreExtension::merge(($context["user_fields"] ?? null), ["email" => CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "getDefaultEmail", [], "method", false, false, false, 101)]);
                // line 102
                yield "                                    ";
                yield Twig\Extension\CoreExtension::include($this->env, $context, "components/user/info_card.html.twig", ["user" =>                 // line 103
($context["user_fields"] ?? null), "can_edit" => true], false);
                // line 105
                yield "
                                </div>
                            </div>
                        </div>
                        ";
                return; yield '';
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 110
            yield "                        ";
            yield CoreExtension::callMacro($macros["fields"], "macro_field", ["",             // line 112
($context["personal_information"] ?? null), __("Check your personnal information"),             // line 114
($context["base_field_options"] ?? null)], 110, $context, $this->getSourceContext());
            // line 115
            yield "
                    </div>
                </div>

            ";
        } else {
            // line 120
            yield "                <input type=\"hidden\" name=\"_users_id_requester\" value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\SessionExtension']->session("glpiID"), "html", null, true);
            yield "\">
            ";
        }
        // line 122
        yield "        </div>
        <div class=\"card-body row mx-0\">
            <div class=\"offset-md-1 col-md-8 col-xxl-6\">
               ";
        // line 125
        yield CoreExtension::callMacro($macros["fields"], "macro_field", ["type", CoreExtension::getAttribute($this->env, $this->source,         // line 127
($context["item"] ?? null), "dropdownType", ["type", Twig\Extension\CoreExtension::merge(["value" => (($__internal_compile_2 =         // line 128
($context["params"] ?? null)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2["type"] ?? null) : null), "width" => "100%", "display" => false, "on_change" => "this.form.submit()"],         // line 132
($context["right_field_options"] ?? null))], "method", false, false, false, 127), _n("Type", "Types", 1),         // line 134
($context["right_field_options"] ?? null)], 125, $context, $this->getSourceContext());
        // line 135
        yield "

               ";
        // line 137
        $context["cat_params"] = Twig\Extension\CoreExtension::merge(($context["right_field_options"] ?? null), ["on_change" => "this.form.submit()"]);
        // line 140
        yield "               ";
        $context["condition"] = ["is_helpdeskvisible" => 1];
        // line 143
        yield "               ";
        if ((0 === CoreExtension::compare((($__internal_compile_3 = ($context["params"] ?? null)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3["type"] ?? null) : null), Twig\Extension\CoreExtension::constant("Ticket::INCIDENT_TYPE")))) {
            // line 144
            yield "                  ";
            $context["condition"] = Twig\Extension\CoreExtension::merge(($context["condition"] ?? null), ["is_incident" => 1]);
            // line 145
            yield "               ";
        } elseif ((0 === CoreExtension::compare((($__internal_compile_4 = ($context["params"] ?? null)) && is_array($__internal_compile_4) || $__internal_compile_4 instanceof ArrayAccess ? ($__internal_compile_4["type"] ?? null) : null), Twig\Extension\CoreExtension::constant("Ticket::DEMAND_TYPE")))) {
            // line 146
            yield "                  ";
            $context["condition"] = Twig\Extension\CoreExtension::merge(($context["condition"] ?? null), ["is_request" => 1]);
            // line 147
            yield "               ";
        }
        // line 148
        yield "               ";
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", ["ITILCategory", "itilcategories_id", (($__internal_compile_5 =         // line 151
($context["params"] ?? null)) && is_array($__internal_compile_5) || $__internal_compile_5 instanceof ArrayAccess ? ($__internal_compile_5["itilcategories_id"] ?? null) : null), _n("Category", "Categories", 1), Twig\Extension\CoreExtension::merge(        // line 153
($context["cat_params"] ?? null), ["condition" => ($context["condition"] ?? null)])], 148, $context, $this->getSourceContext());
        // line 154
        yield "

               ";
        // line 156
        yield CoreExtension::callMacro($macros["fields"], "macro_field", ["urgency", CoreExtension::getAttribute($this->env, $this->source,         // line 158
($context["item"] ?? null), "dropdownUrgency", [["value" => (($__internal_compile_6 =         // line 159
($context["params"] ?? null)) && is_array($__internal_compile_6) || $__internal_compile_6 instanceof ArrayAccess ? ($__internal_compile_6["urgency"] ?? null) : null), "width" => "100%", "display" => false, "required" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 162
($context["right_field_options"] ?? null), "fields_template", [], "any", false, false, false, 162), "isMandatoryField", ["urgency"], "method", false, false, false, 162)]], "method", false, false, false, 158), __("Urgency"),         // line 165
($context["right_field_options"] ?? null)], 156, $context, $this->getSourceContext());
        // line 166
        yield "

               ";
        // line 168
        if (((($__internal_compile_7 = $this->extensions['Glpi\Application\View\Extension\SessionExtension']->session("glpiactiveprofile")) && is_array($__internal_compile_7) || $__internal_compile_7 instanceof ArrayAccess ? ($__internal_compile_7["helpdesk_hardware"] ?? null) : null) && Twig\Extension\CoreExtension::length($this->env->getCharset(), (($__internal_compile_8 = $this->extensions['Glpi\Application\View\Extension\SessionExtension']->session("glpiactiveprofile")) && is_array($__internal_compile_8) || $__internal_compile_8 instanceof ArrayAccess ? ($__internal_compile_8["helpdesk_item_type"] ?? null) : null)))) {
            // line 169
            yield "                  ";
            $context["associated_items"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 170
                yield "                     <a class=\"btn btn-sm btn-ghost-secondary mt-2\" role=\"button\"
                        id=\"btn-collapse-items";
                // line 171
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\"
                        aria-expanded=\"false\" aria-controls=\"collapse-items";
                // line 172
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\"
                        data-bs-toggle=\"collapse\" href=\"#collapse-items";
                // line 173
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\" >
                        <i class=\"fas fa-plus\"></i>
                     </a>
                     <div class=\"collapse\" id=\"collapse-items";
                // line 176
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
                yield "\">
                        ";
                // line 177
                $this->extensions['Glpi\Application\View\Extension\PhpExtension']->call("Item_Ticket::itemAddForm", [($context["item"] ?? null), Twig\Extension\CoreExtension::merge(($context["params"] ?? null), ["_canupdate" => Session::haveRight("ticket", Twig\Extension\CoreExtension::constant("CREATE")), "_tickettemplate" =>                 // line 179
($context["itiltemplate"] ?? null)])]);
                // line 181
                yield "                     </div>
                  ";
                return; yield '';
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 183
            yield "
                  ";
            // line 184
            yield CoreExtension::callMacro($macros["fields"], "macro_field", ["items_id",             // line 186
($context["associated_items"] ?? null), _n("Associated element", "Associated elements", Session::getPluralNumber()),             // line 188
($context["right_field_options"] ?? null)], 184, $context, $this->getSourceContext());
            // line 189
            yield "
               ";
        }
        // line 191
        yield "
               ";
        // line 192
        if (( !CoreExtension::getAttribute($this->env, $this->source, ($context["itiltemplate"] ?? null), "isHiddenField", ["_users_id_observer"], "method", false, false, false, 192) ||  !CoreExtension::getAttribute($this->env, $this->source, ($context["itiltemplate"] ?? null), "isHiddenField", ["_groups_id_observer"], "method", false, false, false, 192))) {
            // line 193
            yield "                  ";
            $context["observer_field"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
                // line 194
                yield "
                     ";
                // line 195
                yield Twig\Extension\CoreExtension::include($this->env, $context, "components/itilobject/actors/main.html.twig", ["item" =>                 // line 196
($context["item"] ?? null), "entities_id" =>                 // line 197
($context["entities_id"] ?? null), "itiltemplate" =>                 // line 198
($context["itiltemplate"] ?? null), "field_options" =>                 // line 199
($context["right_field_options"] ?? null), "canupdate" => true, "returned_itemtypes" => ["User"], "display_actortypes" => ["observer"], "display_labels" => false, "canassigntome" => false]);
                // line 205
                yield "
                  ";
                return; yield '';
            })())) ? '' : new Markup($tmp, $this->env->getCharset());
            // line 207
            yield "                  ";
            yield CoreExtension::callMacro($macros["fields"], "macro_field", ["observer",             // line 209
($context["observer_field"] ?? null), _n("Watcher", "Watchers", Session::getPluralNumber()), Twig\Extension\CoreExtension::merge(            // line 211
($context["right_field_options"] ?? null), ["required" => (CoreExtension::getAttribute($this->env, $this->source,             // line 212
($context["itiltemplate"] ?? null), "isMandatoryField", ["_users_id_observer"], "method", false, false, false, 212) || CoreExtension::getAttribute($this->env, $this->source, ($context["itiltemplate"] ?? null), "isMandatoryField", ["_groups_id_observer"], "method", false, false, false, 212))])], 207, $context, $this->getSourceContext());
            // line 214
            yield "
               ";
        }
        // line 216
        yield "
               ";
        // line 217
        yield CoreExtension::callMacro($macros["fields"], "macro_dropdownField", ["Location", "locations_id", (($__internal_compile_9 =         // line 220
($context["params"] ?? null)) && is_array($__internal_compile_9) || $__internal_compile_9 instanceof ArrayAccess ? ($__internal_compile_9["locations_id"] ?? null) : null), $this->extensions['Glpi\Application\View\Extension\ItemtypeExtension']->getItemtypeName("Location"), Twig\Extension\CoreExtension::merge(        // line 222
($context["right_field_options"] ?? null), ["hide_if_no_elements" => true])], 217, $context, $this->getSourceContext());
        // line 225
        yield "

               ";
        // line 227
        yield CoreExtension::callMacro($macros["fields"], "macro_textField", ["name", (($__internal_compile_10 =         // line 229
($context["params"] ?? null)) && is_array($__internal_compile_10) || $__internal_compile_10 instanceof ArrayAccess ? ($__internal_compile_10["name"] ?? null) : null), __("Title"),         // line 231
($context["right_field_options"] ?? null)], 227, $context, $this->getSourceContext());
        // line 232
        yield "

               ";
        // line 234
        $context["uploads"] = [];
        // line 235
        yield "               ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_content", [], "any", true, true, false, 235)) {
            // line 236
            yield "                  ";
            $context["uploads"] = Twig\Extension\CoreExtension::merge(($context["uploads"] ?? null), ["_content" => CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_content", [], "any", false, false, false, 236), "_tag_content" => CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_tag_content", [], "any", false, false, false, 236)]);
            // line 237
            yield "               ";
        }
        // line 238
        yield "               ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_filename", [], "any", true, true, false, 238)) {
            // line 239
            yield "                  ";
            $context["uploads"] = Twig\Extension\CoreExtension::merge(($context["uploads"] ?? null), ["_filename" => CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_filename", [], "any", false, false, false, 239), "_tag_filename" => CoreExtension::getAttribute($this->env, $this->source, ($context["params"] ?? null), "_tag_filename", [], "any", false, false, false, 239)]);
            // line 240
            yield "               ";
        }
        // line 241
        yield "
               ";
        // line 242
        yield CoreExtension::callMacro($macros["fields"], "macro_textareaField", ["content", (($__internal_compile_11 =         // line 244
($context["params"] ?? null)) && is_array($__internal_compile_11) || $__internal_compile_11 instanceof ArrayAccess ? ($__internal_compile_11["content"] ?? null) : null), __("Description"), Twig\Extension\CoreExtension::merge(        // line 246
($context["right_field_options"] ?? null), ["enable_richtext" => true, "enable_fileupload" => ((CoreExtension::getAttribute($this->env, $this->source,         // line 248
($context["itiltemplate"] ?? null), "isHiddenField", ["_documents_id"], "method", false, false, false, 248)) ? (false) : (true)), "uploads" =>         // line 249
($context["uploads"] ?? null)])], 242, $context, $this->getSourceContext());
        // line 251
        yield "
            </div>
        </div>

      ";
        // line 255
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\PluginExtension']->callPluginHook(Twig\Extension\CoreExtension::constant("Glpi\\Plugin\\Hooks::POST_ITEM_FORM"), ["item" => ($context["item"] ?? null), "options" => ($context["params"] ?? null)]), "html", null, true);
        yield "

        <div class=\"card-footer text-center\">
            <input type=\"hidden\" name=\"entities_id\" value=\"";
        // line 258
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["entities_id"] ?? null), "html", null, true);
        yield "\" />
            <button type=\"submit\" class=\"btn btn-primary\" name=\"add\">
                <i class=\"fas fa-plus\"></i>
                <span>";
        // line 261
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(__("Submit message"), "html", null, true);
        yield "</span>
            </button>
        </div>
    </div>

   ";
        // line 266
        yield Twig\Extension\CoreExtension::include($this->env, $context, "components/itilobject/mainform_close.html.twig");
        yield "
</div>

<script type=\"text/javascript\">
\$(function () {
    \$('#btn-collapse-items";
        // line 271
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield "').on('click', function() {
        \$(this).hide();
    });

    \$('#dropdown_nodelegate";
        // line 275
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield "').on('change', function() {
        var is_for_me = (\$(this).val() == '1');
        \$('#user-info";
        // line 277
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield "-block').toggleClass('d-none', !is_for_me);
        \$('#delegate_other";
        // line 278
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["rand"] ?? null), "html", null, true);
        yield " .card-body')
            .html(\"\")
            .load('";
        // line 280
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\RoutingExtension']->path("ajax/dropdownDelegationUsers.php"), "html", null, true);
        yield "', {
                'right': \"delegate\",
                'nodelegate': (is_for_me ? 1 : 0),
                '_users_id_requester': ";
        // line 283
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_12 = ($context["params"] ?? null)) && is_array($__internal_compile_12) || $__internal_compile_12 instanceof ArrayAccess ? ($__internal_compile_12["_users_id_requester"] ?? null) : null), "html", null, true);
        yield ",
                '_users_id_requester_notif': ";
        // line 284
        yield json_encode((($__internal_compile_13 = ($context["params"] ?? null)) && is_array($__internal_compile_13) || $__internal_compile_13 instanceof ArrayAccess ? ($__internal_compile_13["_users_id_requester_notif"] ?? null) : null));
        yield ",
                'use_notification': ";
        // line 285
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((($__internal_compile_14 = (($__internal_compile_15 = ($context["params"] ?? null)) && is_array($__internal_compile_15) || $__internal_compile_15 instanceof ArrayAccess ? ($__internal_compile_15["_users_id_requester_notif"] ?? null) : null)) && is_array($__internal_compile_14) || $__internal_compile_14 instanceof ArrayAccess ? ($__internal_compile_14["use_notification"] ?? null) : null), "html", null, true);
        yield ",
                'entity_restrict':  ";
        // line 286
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Glpi\Application\View\Extension\SessionExtension']->session("glpiactive_entity"), "html", null, true);
        yield "
            });
    })

    saveActorsToDom();
});
</script>
";
        return; yield '';
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "components/itilobject/selfservice.html.twig";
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
        return array (  444 => 286,  440 => 285,  436 => 284,  432 => 283,  426 => 280,  421 => 278,  417 => 277,  412 => 275,  405 => 271,  397 => 266,  389 => 261,  383 => 258,  377 => 255,  371 => 251,  369 => 249,  368 => 248,  367 => 246,  366 => 244,  365 => 242,  362 => 241,  359 => 240,  356 => 239,  353 => 238,  350 => 237,  347 => 236,  344 => 235,  342 => 234,  338 => 232,  336 => 231,  335 => 229,  334 => 227,  330 => 225,  328 => 222,  327 => 220,  326 => 217,  323 => 216,  319 => 214,  317 => 212,  316 => 211,  315 => 209,  313 => 207,  308 => 205,  306 => 199,  305 => 198,  304 => 197,  303 => 196,  302 => 195,  299 => 194,  296 => 193,  294 => 192,  291 => 191,  287 => 189,  285 => 188,  284 => 186,  283 => 184,  280 => 183,  275 => 181,  273 => 179,  272 => 177,  268 => 176,  262 => 173,  258 => 172,  254 => 171,  251 => 170,  248 => 169,  246 => 168,  242 => 166,  240 => 165,  239 => 162,  238 => 159,  237 => 158,  236 => 156,  232 => 154,  230 => 153,  229 => 151,  227 => 148,  224 => 147,  221 => 146,  218 => 145,  215 => 144,  212 => 143,  209 => 140,  207 => 137,  203 => 135,  201 => 134,  200 => 132,  199 => 128,  198 => 127,  197 => 125,  192 => 122,  186 => 120,  179 => 115,  177 => 114,  176 => 112,  174 => 110,  166 => 105,  164 => 103,  162 => 102,  159 => 101,  156 => 100,  153 => 99,  151 => 98,  146 => 96,  143 => 95,  141 => 94,  135 => 93,  131 => 91,  129 => 89,  128 => 88,  127 => 86,  126 => 84,  123 => 83,  116 => 79,  114 => 78,  113 => 76,  107 => 74,  105 => 73,  100 => 70,  98 => 69,  90 => 64,  82 => 59,  77 => 57,  74 => 56,  64 => 53,  61 => 52,  59 => 51,  54 => 48,  52 => 43,  50 => 41,  49 => 40,  48 => 36,  46 => 35,  43 => 34,  41 => 33,  38 => 32,);
    }

    public function getSourceContext()
    {
        return new Source("", "components/itilobject/selfservice.html.twig", "D:\\nainsixampp\\xampp\\htdocs\\glpi\\templates\\components\\itilobject\\selfservice.html.twig");
    }
}
