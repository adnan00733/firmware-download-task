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
use Twig\TemplateWrapper;

/* admin/software_versions/index.html.twig */
class __TwigTemplate_79f6090c7cab73e8510ee9fd2b6a8ec9 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/software_versions/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Admin Panel";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <section class=\"admin-shell\">
        <div class=\"toolbar\">
            <div>
                <p class=\"eyebrow\">Admin Panel</p>
                <h1>Software versions</h1>
                <p class=\"lead\">Manage the firmware dataset that powers the customer download flow.</p>
            </div>
            <div class=\"toolbar-actions\">
                <a class=\"button-secondary\" href=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_software_download");
        yield "\">Customer page</a>
                <a class=\"button-primary\" href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_software_versions_new");
        yield "\">Add entry</a>
            </div>
        </div>

        <div class=\"table-card\">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>System version</th>
                        <th>System version alt</th>
                        <th>Latest</th>
                        <th>ST</th>
                        <th>GD</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    ";
        // line 33
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 33, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 34
            yield "                        <tr>
                            <td>";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "name", [], "any", false, false, false, 35), "html", null, true);
            yield "</td>
                            <td>";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "systemVersion", [], "any", false, false, false, 36), "html", null, true);
            yield "</td>
                            <td>";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "systemVersionAlt", [], "any", false, false, false, 37), "html", null, true);
            yield "</td>
                            <td>";
            // line 38
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "latest", [], "any", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Yes") : ("No"));
            yield "</td>
                            <td>";
            // line 39
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "st", [], "any", false, false, false, 39)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Yes") : ("No"));
            yield "</td>
                            <td>";
            // line 40
            yield (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "gd", [], "any", false, false, false, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("Yes") : ("No"));
            yield "</td>
                            <td class=\"row-actions\">
                                <a href=\"";
            // line 42
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_software_versions_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 42)]), "html", null, true);
            yield "\">Edit</a>
                                <form method=\"post\" action=\"";
            // line 43
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_software_versions_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 43)]), "html", null, true);
            yield "\" onsubmit=\"return confirm('Delete this entry?');\">
                                    <input type=\"hidden\" name=\"_token\" value=\"";
            // line 44
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete_" . CoreExtension::getAttribute($this->env, $this->source, $context["item"], "id", [], "any", false, false, false, 44))), "html", null, true);
            yield "\">
                                    <button type=\"submit\" class=\"link-button\">Delete</button>
                                </form>
                            </td>
                        </tr>
                    ";
            $context['_iterated'] = true;
        }
        // line 49
        if (!$context['_iterated']) {
            // line 50
            yield "                        <tr>
                            <td colspan=\"7\">No entries found.</td>
                        </tr>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 54
        yield "                </tbody>
            </table>
        </div>
    </section>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/software_versions/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  182 => 54,  173 => 50,  171 => 49,  161 => 44,  157 => 43,  153 => 42,  148 => 40,  144 => 39,  140 => 38,  136 => 37,  132 => 36,  128 => 35,  125 => 34,  120 => 33,  99 => 15,  95 => 14,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Admin Panel{% endblock %}

{% block body %}
    <section class=\"admin-shell\">
        <div class=\"toolbar\">
            <div>
                <p class=\"eyebrow\">Admin Panel</p>
                <h1>Software versions</h1>
                <p class=\"lead\">Manage the firmware dataset that powers the customer download flow.</p>
            </div>
            <div class=\"toolbar-actions\">
                <a class=\"button-secondary\" href=\"{{ path('app_software_download') }}\">Customer page</a>
                <a class=\"button-primary\" href=\"{{ path('admin_software_versions_new') }}\">Add entry</a>
            </div>
        </div>

        <div class=\"table-card\">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>System version</th>
                        <th>System version alt</th>
                        <th>Latest</th>
                        <th>ST</th>
                        <th>GD</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    {% for item in items %}
                        <tr>
                            <td>{{ item.name }}</td>
                            <td>{{ item.systemVersion }}</td>
                            <td>{{ item.systemVersionAlt }}</td>
                            <td>{{ item.latest ? 'Yes' : 'No' }}</td>
                            <td>{{ item.st ? 'Yes' : 'No' }}</td>
                            <td>{{ item.gd ? 'Yes' : 'No' }}</td>
                            <td class=\"row-actions\">
                                <a href=\"{{ path('admin_software_versions_edit', { id: item.id }) }}\">Edit</a>
                                <form method=\"post\" action=\"{{ path('admin_software_versions_delete', { id: item.id }) }}\" onsubmit=\"return confirm('Delete this entry?');\">
                                    <input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('delete_' ~ item.id) }}\">
                                    <button type=\"submit\" class=\"link-button\">Delete</button>
                                </form>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"7\">No entries found.</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </section>
{% endblock %}
", "admin/software_versions/index.html.twig", "C:\\xampp\\htdocs\\firmware-download-task\\templates\\admin\\software_versions\\index.html.twig");
    }
}
