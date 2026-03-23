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

/* admin/software_versions/form.html.twig */
class __TwigTemplate_7ed4222365684414279db677f5714104 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/software_versions/form.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 3, $this->source); })()), "html", null, true);
        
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
                <h1>";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 10, $this->source); })()), "html", null, true);
        yield "</h1>
                <p class=\"lead\">The save action updates the live dataset used by the customer-facing lookup.</p>
            </div>
            <div class=\"toolbar-actions\">
                <a class=\"button-secondary\" href=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_software_versions_index");
        yield "\">Back to list</a>
            </div>
        </div>

        <div class=\"form-card\">
            ";
        // line 19
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 19, $this->source); })()), 'form_start', ["attr" => ["id" => "software-version-form", "class" => "stack-lg"]]);
        yield "
                <div class=\"field-grid\">
                    ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 21, $this->source); })()), "name", [], "any", false, false, false, 21), 'row');
        yield "
                    ";
        // line 22
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 22, $this->source); })()), "systemVersion", [], "any", false, false, false, 22), 'row');
        yield "
                    ";
        // line 23
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 23, $this->source); })()), "systemVersionAlt", [], "any", false, false, false, 23), 'row');
        yield "
                    ";
        // line 24
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 24, $this->source); })()), "link", [], "any", false, false, false, 24), 'row');
        yield "
                    ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), "st", [], "any", false, false, false, 25), 'row');
        yield "
                    ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 26, $this->source); })()), "gd", [], "any", false, false, false, 26), 'row');
        yield "
                </div>
                <div class=\"checkbox-row\">
                    ";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 29, $this->source); })()), "latest", [], "any", false, false, false, 29), 'row');
        yield "
                </div>
                ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 31, $this->source); })()), "notes", [], "any", false, false, false, 31), 'row');
        yield "
                <div class=\"actions-row\">
                    <button type=\"submit\" class=\"button-primary\">Save entry</button>
                </div>
            ";
        // line 35
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 35, $this->source); })()), 'form_end');
        yield "
        </div>
    </section>

    <script>
        const systemVersion = document.getElementById('software_version_systemVersion');
        const systemVersionAlt = document.getElementById('software_version_systemVersionAlt');

        if (systemVersion && systemVersionAlt) {
            systemVersion.addEventListener('input', () => {
                if (!systemVersionAlt.dataset.touched && systemVersion.value) {
                    systemVersionAlt.value = systemVersion.value.replace(/^[vV]/, '');
                }
            });

            systemVersionAlt.addEventListener('input', () => {
                if (systemVersionAlt.value !== '') {
                    systemVersionAlt.dataset.touched = '1';
                } else {
                    delete systemVersionAlt.dataset.touched;
                }
            });
        }
    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/software_versions/form.html.twig";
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
        return array (  149 => 35,  142 => 31,  137 => 29,  131 => 26,  127 => 25,  123 => 24,  119 => 23,  115 => 22,  111 => 21,  106 => 19,  98 => 14,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ title }}{% endblock %}

{% block body %}
    <section class=\"admin-shell\">
        <div class=\"toolbar\">
            <div>
                <p class=\"eyebrow\">Admin Panel</p>
                <h1>{{ title }}</h1>
                <p class=\"lead\">The save action updates the live dataset used by the customer-facing lookup.</p>
            </div>
            <div class=\"toolbar-actions\">
                <a class=\"button-secondary\" href=\"{{ path('admin_software_versions_index') }}\">Back to list</a>
            </div>
        </div>

        <div class=\"form-card\">
            {{ form_start(form, { attr: { id: 'software-version-form', class: 'stack-lg' } }) }}
                <div class=\"field-grid\">
                    {{ form_row(form.name) }}
                    {{ form_row(form.systemVersion) }}
                    {{ form_row(form.systemVersionAlt) }}
                    {{ form_row(form.link) }}
                    {{ form_row(form.st) }}
                    {{ form_row(form.gd) }}
                </div>
                <div class=\"checkbox-row\">
                    {{ form_row(form.latest) }}
                </div>
                {{ form_row(form.notes) }}
                <div class=\"actions-row\">
                    <button type=\"submit\" class=\"button-primary\">Save entry</button>
                </div>
            {{ form_end(form) }}
        </div>
    </section>

    <script>
        const systemVersion = document.getElementById('software_version_systemVersion');
        const systemVersionAlt = document.getElementById('software_version_systemVersionAlt');

        if (systemVersion && systemVersionAlt) {
            systemVersion.addEventListener('input', () => {
                if (!systemVersionAlt.dataset.touched && systemVersion.value) {
                    systemVersionAlt.value = systemVersion.value.replace(/^[vV]/, '');
                }
            });

            systemVersionAlt.addEventListener('input', () => {
                if (systemVersionAlt.value !== '') {
                    systemVersionAlt.dataset.touched = '1';
                } else {
                    delete systemVersionAlt.dataset.touched;
                }
            });
        }
    </script>
{% endblock %}
", "admin/software_versions/form.html.twig", "C:\\xampp\\htdocs\\firmware-download-task\\templates\\admin\\software_versions\\form.html.twig");
    }
}
