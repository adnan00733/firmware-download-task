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

/* download/index.html.twig */
class __TwigTemplate_c7419a1c4eec46f5c481f02a29b67e52 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "download/index.html.twig"));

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

        yield "Software Download";
        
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
        yield "    <section class=\"hero-card\">
        <p class=\"eyebrow\">Firmware Finder</p>
        <h1>Update the software for your CarPlay / Android Auto MMI</h1>
        <p class=\"lead\">
            Enter your current software and hardware version to get the correct download links for your device.
        </p>

        ";
        // line 13
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["lookupForm"]) || array_key_exists("lookupForm", $context) ? $context["lookupForm"] : (function () { throw new RuntimeError('Variable "lookupForm" does not exist.', 13, $this->source); })()), 'form_start', ["attr" => ["id" => "software-lookup-form", "class" => "stack-lg"]]);
        yield "
            <div class=\"field-grid\">
                ";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lookupForm"]) || array_key_exists("lookupForm", $context) ? $context["lookupForm"] : (function () { throw new RuntimeError('Variable "lookupForm" does not exist.', 15, $this->source); })()), "version", [], "any", false, false, false, 15), 'row');
        yield "
                ";
        // line 16
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lookupForm"]) || array_key_exists("lookupForm", $context) ? $context["lookupForm"] : (function () { throw new RuntimeError('Variable "lookupForm" does not exist.', 16, $this->source); })()), "mcuVersion", [], "any", false, false, false, 16), 'row');
        yield "
                ";
        // line 17
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["lookupForm"]) || array_key_exists("lookupForm", $context) ? $context["lookupForm"] : (function () { throw new RuntimeError('Variable "lookupForm" does not exist.', 17, $this->source); })()), "hwVersion", [], "any", false, false, false, 17), 'row');
        yield "
            </div>
            <div class=\"actions-row\">
                <button type=\"submit\" class=\"button-primary\">Check</button>
                <a class=\"button-secondary\" href=\"";
        // line 21
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_software_versions_index");
        yield "\">Admin panel</a>
            </div>
        ";
        // line 23
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["lookupForm"]) || array_key_exists("lookupForm", $context) ? $context["lookupForm"] : (function () { throw new RuntimeError('Variable "lookupForm" does not exist.', 23, $this->source); })()), 'form_end');
        yield "

        <div id=\"lookup-result\" class=\"result-panel is-hidden\"></div>

        <div class=\"help-block\">
            <h2>Where do I find my current software?</h2>
            <p>You can find it in MMI settings, then System, then System/Firmware version.</p>
        </div>

        <div class=\"warning-card\">
            <strong>Warning!!!</strong>
            <p>
                Entering an incorrect software number and uploading it to another version of MMI will brick the MMI.
                In most cases this can be reversed, but only with support assistance.
            </p>
            <p>
                BimmerTech is not responsible for errors in software uploading caused by using the incorrect version.
                After that, replacement under warranty cannot be considered.
            </p>
        </div>
    </section>

    <script>
        const lookupForm = document.getElementById('software-lookup-form');
        const resultPanel = document.getElementById('lookup-result');

        lookupForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            resultPanel.classList.remove('is-hidden', 'is-error', 'is-success');
            resultPanel.innerHTML = 'Checking...';

            const formData = new FormData(lookupForm);
            const payload = {
                version: formData.get('software_lookup[version]') || '',
                mcuVersion: formData.get('software_lookup[mcuVersion]') || '',
                hwVersion: formData.get('software_lookup[hwVersion]') || '',
            };

            try {
                const response = await fetch('";
        // line 62
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("api_software_version");
        yield "', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();
                const isSuccess = Boolean(data.versionExist);
                resultPanel.classList.add(isSuccess ? 'is-success' : 'is-error');

                let html = '<p>' + (data.msg || 'No message received.') + '</p>';
                const links = [];

                if (data.st) {
                    links.push('<a href=\"' + data.st + '\" target=\"_blank\" rel=\"noopener\">ST Version</a>');
                }

                if (data.gd) {
                    links.push('<a href=\"' + data.gd + '\" target=\"_blank\" rel=\"noopener\">GD Version</a>');
                }

                if (links.length) {
                    html += '<div class=\"download-links\">' + links.join('') + '</div>';
                }

                resultPanel.innerHTML = html;
            } catch (error) {
                resultPanel.classList.add('is-error');
                resultPanel.innerHTML = '<p>Failed to fetch software details. Please try again.</p>';
            }
        });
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
        return "download/index.html.twig";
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
        return array (  161 => 62,  119 => 23,  114 => 21,  107 => 17,  103 => 16,  99 => 15,  94 => 13,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Software Download{% endblock %}

{% block body %}
    <section class=\"hero-card\">
        <p class=\"eyebrow\">Firmware Finder</p>
        <h1>Update the software for your CarPlay / Android Auto MMI</h1>
        <p class=\"lead\">
            Enter your current software and hardware version to get the correct download links for your device.
        </p>

        {{ form_start(lookupForm, { attr: { id: 'software-lookup-form', class: 'stack-lg' } }) }}
            <div class=\"field-grid\">
                {{ form_row(lookupForm.version) }}
                {{ form_row(lookupForm.mcuVersion) }}
                {{ form_row(lookupForm.hwVersion) }}
            </div>
            <div class=\"actions-row\">
                <button type=\"submit\" class=\"button-primary\">Check</button>
                <a class=\"button-secondary\" href=\"{{ path('admin_software_versions_index') }}\">Admin panel</a>
            </div>
        {{ form_end(lookupForm) }}

        <div id=\"lookup-result\" class=\"result-panel is-hidden\"></div>

        <div class=\"help-block\">
            <h2>Where do I find my current software?</h2>
            <p>You can find it in MMI settings, then System, then System/Firmware version.</p>
        </div>

        <div class=\"warning-card\">
            <strong>Warning!!!</strong>
            <p>
                Entering an incorrect software number and uploading it to another version of MMI will brick the MMI.
                In most cases this can be reversed, but only with support assistance.
            </p>
            <p>
                BimmerTech is not responsible for errors in software uploading caused by using the incorrect version.
                After that, replacement under warranty cannot be considered.
            </p>
        </div>
    </section>

    <script>
        const lookupForm = document.getElementById('software-lookup-form');
        const resultPanel = document.getElementById('lookup-result');

        lookupForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            resultPanel.classList.remove('is-hidden', 'is-error', 'is-success');
            resultPanel.innerHTML = 'Checking...';

            const formData = new FormData(lookupForm);
            const payload = {
                version: formData.get('software_lookup[version]') || '',
                mcuVersion: formData.get('software_lookup[mcuVersion]') || '',
                hwVersion: formData.get('software_lookup[hwVersion]') || '',
            };

            try {
                const response = await fetch('{{ path('api_software_version') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();
                const isSuccess = Boolean(data.versionExist);
                resultPanel.classList.add(isSuccess ? 'is-success' : 'is-error');

                let html = '<p>' + (data.msg || 'No message received.') + '</p>';
                const links = [];

                if (data.st) {
                    links.push('<a href=\"' + data.st + '\" target=\"_blank\" rel=\"noopener\">ST Version</a>');
                }

                if (data.gd) {
                    links.push('<a href=\"' + data.gd + '\" target=\"_blank\" rel=\"noopener\">GD Version</a>');
                }

                if (links.length) {
                    html += '<div class=\"download-links\">' + links.join('') + '</div>';
                }

                resultPanel.innerHTML = html;
            } catch (error) {
                resultPanel.classList.add('is-error');
                resultPanel.innerHTML = '<p>Failed to fetch software details. Please try again.</p>';
            }
        });
    </script>
{% endblock %}
", "download/index.html.twig", "C:\\xampp\\htdocs\\firmware-download-task\\templates\\download\\index.html.twig");
    }
}
