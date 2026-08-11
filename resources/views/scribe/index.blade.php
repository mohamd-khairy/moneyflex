<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>MoneyFlex API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://moneyflex.test";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-customers" class="tocify-header">
                <li class="tocify-item level-1" data-unique="customers">
                    <a href="#customers">Customers</a>
                </li>
                                    <ul id="tocify-subheader-customers" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="customers-GETapi-v1-customers">
                                <a href="#customers-GETapi-v1-customers">List customers</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="customers-POSTapi-v1-customers">
                                <a href="#customers-POSTapi-v1-customers">Create a customer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="customers-GETapi-v1-customers--id-">
                                <a href="#customers-GETapi-v1-customers--id-">View a customer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="customers-PUTapi-v1-customers--id-">
                                <a href="#customers-PUTapi-v1-customers--id-">Update a customer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="customers-DELETEapi-v1-customers--id-">
                                <a href="#customers-DELETEapi-v1-customers--id-">Delete a customer</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-services" class="tocify-header">
                <li class="tocify-item level-1" data-unique="services">
                    <a href="#services">Services</a>
                </li>
                                    <ul id="tocify-subheader-services" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="services-GETapi-v1-customers--customer_id--services">
                                <a href="#services-GETapi-v1-customers--customer_id--services">View the services of a customer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-POSTapi-v1-customers--customer_id--services">
                                <a href="#services-POSTapi-v1-customers--customer_id--services">Create a service for a customer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-GETapi-v1-services">
                                <a href="#services-GETapi-v1-services">List all services</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-POSTapi-v1-services">
                                <a href="#services-POSTapi-v1-services">Create a service</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-GETapi-v1-services--id-">
                                <a href="#services-GETapi-v1-services--id-">View a service</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-PUTapi-v1-services--id-">
                                <a href="#services-PUTapi-v1-services--id-">Update a service</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="services-DELETEapi-v1-services--id-">
                                <a href="#services-DELETEapi-v1-services--id-">Delete a service</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: August 11, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>Customer and service management for MoneyFlex.</p>
<aside>
    <strong>Base URL</strong>: <code>http://moneyflex.test</code>
</aside>
<pre><code>Every endpoint lives under `/api/v1` and requires HTTP Basic Authentication.

Responses are always JSON. A single record is wrapped in `data`; lists add `links` and `meta`
for pagination. Validation failures return `422` with a `message` and an `errors` object keyed
by field. Missing or wrong credentials return `401` with a `WWW-Authenticate: Basic` header.

Service reads are cached and invalidated automatically whenever a service or its customer changes.

&lt;aside&gt;Code examples for each endpoint are on the right (or in the content on mobile). Use the
tabs to switch language.&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header in the form <strong><code>"Basic {credentials}"</code></strong>.
The value of <code>{credentials}</code> should be your username/id and your password, joined with a colon (:),
and then base64-encoded.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Authenticate with the email and password of a user in the <code>users</code> table, sent as HTTP Basic credentials. Running <code>php artisan db:seed</code> creates <b>test@example.com</b> with the password <b>password</b>.</p>

        <h1 id="customers">Customers</h1>

    <p>Create, read, update and delete customers.</p>

                                <h2 id="customers-GETapi-v1-customers">List customers</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Newest first. Unknown filter values are rejected with 422 rather than ignored, and blank
values ("?status=") mean "no filter". Results tie-break on id desc so paging stays stable
when the sorted column repeats.</p>

<span id="example-requests-GETapi-v1-customers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://moneyflex.test/api/v1/customers?search=ahmed&amp;sort=created_at&amp;direction=desc&amp;per_page=15&amp;page=1&amp;status=active" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers"
);

const params = {
    "search": "ahmed",
    "sort": "created_at",
    "direction": "desc",
    "per_page": "15",
    "page": "1",
    "status": "active",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-customers">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 44,
            &quot;name&quot;: &quot;Ms. Audra Crooks II&quot;,
            &quot;email&quot;: &quot;gulgowski.asia@example.com&quot;,
            &quot;phone&quot;: &quot;+201170776343&quot;,
            &quot;address&quot;: &quot;1582 Lexus Mount Apt. 498, West Noahmouth&quot;,
            &quot;date_of_birth&quot;: &quot;2001-08-11&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        },
        {
            &quot;id&quot;: 45,
            &quot;name&quot;: &quot;Miss Jazlyn Keebler III&quot;,
            &quot;email&quot;: &quot;bauch.marcelo@example.com&quot;,
            &quot;phone&quot;: &quot;+201248669606&quot;,
            &quot;address&quot;: &quot;4351 Keely Wells, Lefflerhaven&quot;,
            &quot;date_of_birth&quot;: &quot;1958-03-16&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;/?page=1&quot;,
        &quot;last&quot;: &quot;/?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;/&quot;,
        &quot;per_page&quot;: 15,
        &quot;to&quot;: 2,
        &quot;total&quot;: 2
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-customers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-customers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-customers"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-customers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-customers">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-customers" data-method="GET"
      data-path="api/v1/customers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-customers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-customers"
                    onclick="tryItOut('GETapi-v1-customers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-customers"
                    onclick="cancelTryOut('GETapi-v1-customers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-customers"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/customers</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-customers"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-customers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-customers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-customers"
               value="ahmed"
               data-component="query">
    <br>
<p>Match against name, email or phone. LIKE wildcards are escaped, so "50%" looks for a literal percent sign. Must not be greater than 255 characters. Example: <code>ahmed</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v1-customers"
               value="created_at"
               data-component="query">
    <br>
<p>Column to sort by. One of: id, name, email, status, created_at. Example: <code>created_at</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>id</code></li> <li><code>name</code></li> <li><code>email</code></li> <li><code>status</code></li> <li><code>created_at</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>direction</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direction"                data-endpoint="GETapi-v1-customers"
               value="desc"
               data-component="query">
    <br>
<p>Sort direction. Example: <code>desc</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>asc</code></li> <li><code>desc</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-customers"
               value="15"
               data-component="query">
    <br>
<p>Results per page, 1 to 100. Must be at least 1. Must not be greater than 100. Example: <code>15</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-customers"
               value="1"
               data-component="query">
    <br>
<p>Page number. Must be at least 1. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v1-customers"
               value="active"
               data-component="query">
    <br>
<p>Filter by status. One of: active, inactive. Example: <code>active</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>active</code></li> <li><code>inactive</code></li></ul>
            </div>
                </form>

                    <h2 id="customers-POSTapi-v1-customers">Create a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-customers">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://moneyflex.test/api/v1/customers" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Ahmed Hassan\",
    \"email\": \"ahmed@example.com\",
    \"phone\": \"+201234567890\",
    \"address\": \"12 Nile St, Cairo\",
    \"date_of_birth\": \"1990-05-17\",
    \"status\": \"active\",
    \"notes\": \"Walk-in customer.\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Ahmed Hassan",
    "email": "ahmed@example.com",
    "phone": "+201234567890",
    "address": "12 Nile St, Cairo",
    "date_of_birth": "1990-05-17",
    "status": "active",
    "notes": "Walk-in customer."
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-customers">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 46,
        &quot;name&quot;: &quot;Ms. Audra Crooks II&quot;,
        &quot;email&quot;: &quot;idickens@example.org&quot;,
        &quot;phone&quot;: &quot;+201444014763&quot;,
        &quot;address&quot;: &quot;16748 Lyric Loop, New Theoburgh&quot;,
        &quot;date_of_birth&quot;: &quot;2007-01-02&quot;,
        &quot;status&quot;: &quot;active&quot;,
        &quot;notes&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-customers" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-customers"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-customers"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-customers" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-customers">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-customers" data-method="POST"
      data-path="api/v1/customers"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-customers', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-customers"
                    onclick="tryItOut('POSTapi-v1-customers');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-customers"
                    onclick="cancelTryOut('POSTapi-v1-customers');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-customers"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/customers</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-customers"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-customers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-customers"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-customers"
               value="Ahmed Hassan"
               data-component="body">
    <br>
<p>The customer's full name. Must not be greater than 255 characters. Example: <code>Ahmed Hassan</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-customers"
               value="ahmed@example.com"
               data-component="body">
    <br>
<p>Unique across customers. Lower-cased before it is stored. Must be a valid email address. Must not be greater than 255 characters. Example: <code>ahmed@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="POSTapi-v1-customers"
               value="+201234567890"
               data-component="body">
    <br>
<p>Contact number. Must not be greater than 30 characters. Example: <code>+201234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>address</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="address"                data-endpoint="POSTapi-v1-customers"
               value="12 Nile St, Cairo"
               data-component="body">
    <br>
<p>Postal address. Must not be greater than 255 characters. Example: <code>12 Nile St, Cairo</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_of_birth</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date_of_birth"                data-endpoint="POSTapi-v1-customers"
               value="1990-05-17"
               data-component="body">
    <br>
<p>Date of birth. Must be before today. Must be a valid date. Must be a date before <code>today</code>. Example: <code>1990-05-17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v1-customers"
               value="active"
               data-component="body">
    <br>
<p>One of: active, inactive. Defaults to active. Example: <code>active</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>active</code></li> <li><code>inactive</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>notes</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="notes"                data-endpoint="POSTapi-v1-customers"
               value="Walk-in customer."
               data-component="body">
    <br>
<p>Free-text notes. Must not be greater than 2000 characters. Example: <code>Walk-in customer.</code></p>
        </div>
        </form>

                    <h2 id="customers-GETapi-v1-customers--id-">View a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-customers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://moneyflex.test/api/v1/customers/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-customers--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 47,
        &quot;name&quot;: &quot;Morgan Hirthe&quot;,
        &quot;email&quot;: &quot;dare.emelie@example.com&quot;,
        &quot;phone&quot;: &quot;+201410319279&quot;,
        &quot;address&quot;: &quot;427 Predovic Ridge, Baileemouth&quot;,
        &quot;date_of_birth&quot;: &quot;1988-05-14&quot;,
        &quot;status&quot;: &quot;active&quot;,
        &quot;notes&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Customer not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-customers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-customers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-customers--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-customers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-customers--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-customers--id-" data-method="GET"
      data-path="api/v1/customers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-customers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-customers--id-"
                    onclick="tryItOut('GETapi-v1-customers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-customers--id-"
                    onclick="cancelTryOut('GETapi-v1-customers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-customers--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/customers/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-customers--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-customers--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the customer. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="customers-PUTapi-v1-customers--id-">Update a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Send only the fields you want to change; PUT and PATCH behave identically. An email that is
unchanged does not trip the unique rule.</p>

<span id="example-requests-PUTapi-v1-customers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://moneyflex.test/api/v1/customers/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"Ahmed Hassan\",
    \"email\": \"ahmed@example.com\",
    \"phone\": \"+201234567890\",
    \"address\": \"12 Nile St, Cairo\",
    \"date_of_birth\": \"1990-05-17\",
    \"status\": \"active\",
    \"notes\": \"Walk-in customer.\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "Ahmed Hassan",
    "email": "ahmed@example.com",
    "phone": "+201234567890",
    "address": "12 Nile St, Cairo",
    "date_of_birth": "1990-05-17",
    "status": "active",
    "notes": "Walk-in customer."
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-customers--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 48,
        &quot;name&quot;: &quot;Ms. Audra Crooks II&quot;,
        &quot;email&quot;: &quot;aschuster@example.com&quot;,
        &quot;phone&quot;: &quot;+201762102042&quot;,
        &quot;address&quot;: &quot;77432 Amber Crossing, Leuschkeland&quot;,
        &quot;date_of_birth&quot;: &quot;1980-12-28&quot;,
        &quot;status&quot;: &quot;active&quot;,
        &quot;notes&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Customer not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-customers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-customers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-customers--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-customers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-customers--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-customers--id-" data-method="PUT"
      data-path="api/v1/customers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-customers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-customers--id-"
                    onclick="tryItOut('PUTapi-v1-customers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-customers--id-"
                    onclick="cancelTryOut('PUTapi-v1-customers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-customers--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/customers/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/customers/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-customers--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-customers--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the customer. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-v1-customers--id-"
               value="Ahmed Hassan"
               data-component="body">
    <br>
<p>The customer's full name. Must not be greater than 255 characters. Example: <code>Ahmed Hassan</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="PUTapi-v1-customers--id-"
               value="ahmed@example.com"
               data-component="body">
    <br>
<p>Unique across customers. Lower-cased before it is stored. Must be a valid email address. Must not be greater than 255 characters. Example: <code>ahmed@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>phone</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="phone"                data-endpoint="PUTapi-v1-customers--id-"
               value="+201234567890"
               data-component="body">
    <br>
<p>Contact number. Must not be greater than 30 characters. Example: <code>+201234567890</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>address</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="address"                data-endpoint="PUTapi-v1-customers--id-"
               value="12 Nile St, Cairo"
               data-component="body">
    <br>
<p>Postal address. Must not be greater than 255 characters. Example: <code>12 Nile St, Cairo</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_of_birth</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="date_of_birth"                data-endpoint="PUTapi-v1-customers--id-"
               value="1990-05-17"
               data-component="body">
    <br>
<p>Date of birth. Must be before today. Must be a valid date. Must be a date before <code>today</code>. Example: <code>1990-05-17</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v1-customers--id-"
               value="active"
               data-component="body">
    <br>
<p>One of: active, inactive. Defaults to active. Example: <code>active</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>active</code></li> <li><code>inactive</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>notes</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="notes"                data-endpoint="PUTapi-v1-customers--id-"
               value="Walk-in customer."
               data-component="body">
    <br>
<p>Free-text notes. Must not be greater than 2000 characters. Example: <code>Walk-in customer.</code></p>
        </div>
        </form>

                    <h2 id="customers-DELETEapi-v1-customers--id-">Delete a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>The customer's services are deleted with them (ON DELETE CASCADE).</p>

<span id="example-requests-DELETEapi-v1-customers--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://moneyflex.test/api/v1/customers/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-customers--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Customer deleted.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Customer not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-customers--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-customers--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-customers--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-customers--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-customers--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-customers--id-" data-method="DELETE"
      data-path="api/v1/customers/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-customers--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-customers--id-"
                    onclick="tryItOut('DELETEapi-v1-customers--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-customers--id-"
                    onclick="cancelTryOut('DELETEapi-v1-customers--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-customers--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/customers/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-customers--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-customers--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-customers--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the customer. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="services">Services</h1>

    <p>Services scoped to a single customer: /api/v1/customers/{customer}/services.</p>

                                <h2 id="services-GETapi-v1-customers--customer_id--services">View the services of a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Same filters as "List all services", minus customer_id, which the URL already fixes.
Cached per customer.</p>

<span id="example-requests-GETapi-v1-customers--customer_id--services">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://moneyflex.test/api/v1/customers/1/services?search=loan&amp;sort=created_at&amp;direction=desc&amp;per_page=15&amp;page=1&amp;status=active&amp;customer_id=1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers/1/services"
);

const params = {
    "search": "loan",
    "sort": "created_at",
    "direction": "desc",
    "per_page": "15",
    "page": "1",
    "status": "active",
    "customer_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-customers--customer_id--services">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 41,
            &quot;customer_id&quot;: 49,
            &quot;name&quot;: &quot;Business Account&quot;,
            &quot;description&quot;: &quot;Et animi quos velit et fugiat.&quot;,
            &quot;price&quot;: &quot;5643.52&quot;,
            &quot;status&quot;: &quot;pending&quot;,
            &quot;starts_at&quot;: &quot;2025-08-27&quot;,
            &quot;ends_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;customer&quot;: {
                &quot;id&quot;: 49,
                &quot;name&quot;: &quot;Jermaine Tillman&quot;,
                &quot;email&quot;: &quot;mya96@example.com&quot;,
                &quot;phone&quot;: &quot;+201762102042&quot;,
                &quot;address&quot;: &quot;77432 Amber Crossing, Leuschkeland&quot;,
                &quot;date_of_birth&quot;: &quot;1980-12-28&quot;,
                &quot;status&quot;: &quot;active&quot;,
                &quot;notes&quot;: null,
                &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
            }
        },
        {
            &quot;id&quot;: 42,
            &quot;customer_id&quot;: 50,
            &quot;name&quot;: &quot;Payroll Processing&quot;,
            &quot;description&quot;: &quot;Modi ipsum nostrum omnis autem et.&quot;,
            &quot;price&quot;: &quot;4978.61&quot;,
            &quot;status&quot;: &quot;pending&quot;,
            &quot;starts_at&quot;: &quot;2026-06-26&quot;,
            &quot;ends_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;customer&quot;: {
                &quot;id&quot;: 50,
                &quot;name&quot;: &quot;Henri Mitchell&quot;,
                &quot;email&quot;: &quot;tleuschke@example.net&quot;,
                &quot;phone&quot;: &quot;+201691282316&quot;,
                &quot;address&quot;: &quot;82083 Daphne Meadow Suite 788, Verliebury&quot;,
                &quot;date_of_birth&quot;: &quot;1962-02-17&quot;,
                &quot;status&quot;: &quot;active&quot;,
                &quot;notes&quot;: null,
                &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
            }
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;/?page=1&quot;,
        &quot;last&quot;: &quot;/?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;/&quot;,
        &quot;per_page&quot;: 15,
        &quot;to&quot;: 2,
        &quot;total&quot;: 2
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Customer not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-customers--customer_id--services" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-customers--customer_id--services"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-customers--customer_id--services"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-customers--customer_id--services" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-customers--customer_id--services">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-customers--customer_id--services" data-method="GET"
      data-path="api/v1/customers/{customer_id}/services"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-customers--customer_id--services', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-customers--customer_id--services"
                    onclick="tryItOut('GETapi-v1-customers--customer_id--services');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-customers--customer_id--services"
                    onclick="cancelTryOut('GETapi-v1-customers--customer_id--services');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-customers--customer_id--services"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/customers/{customer_id}/services</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-customers--customer_id--services"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="1"
               data-component="url">
    <br>
<p>The id of the customer. Example: <code>1</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="loan"
               data-component="query">
    <br>
<p>Match against name or description. LIKE wildcards are escaped, so "50%" looks for a literal percent sign. Must not be greater than 255 characters. Example: <code>loan</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="created_at"
               data-component="query">
    <br>
<p>Column to sort by. One of: id, name, price, status, starts_at, created_at. Example: <code>created_at</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>id</code></li> <li><code>name</code></li> <li><code>price</code></li> <li><code>status</code></li> <li><code>starts_at</code></li> <li><code>created_at</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>direction</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direction"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="desc"
               data-component="query">
    <br>
<p>Sort direction. Example: <code>desc</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>asc</code></li> <li><code>desc</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="15"
               data-component="query">
    <br>
<p>Results per page, 1 to 100. Must be at least 1. Must not be greater than 100. Example: <code>15</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="1"
               data-component="query">
    <br>
<p>Page number. Must be at least 1. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="active"
               data-component="query">
    <br>
<p>Filter by status. One of: pending, active, completed, cancelled. Example: <code>active</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>pending</code></li> <li><code>active</code></li> <li><code>completed</code></li> <li><code>cancelled</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="GETapi-v1-customers--customer_id--services"
               value="1"
               data-component="query">
    <br>
<p>Only services belonging to this customer. Ignored on the nested /customers/{customer}/services route, which is already scoped. Must match an existing stored value. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="services-POSTapi-v1-customers--customer_id--services">Create a service for a customer</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>The owner comes from the URL. Sending customer_id in the body is rejected with 422 rather
than ignored, so a mismatch can never pass silently.</p>

<span id="example-requests-POSTapi-v1-customers--customer_id--services">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://moneyflex.test/api/v1/customers/1/services" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"customer_id\": 1,
    \"name\": \"Personal Loan\",
    \"description\": \"Monthly instalments over twelve months.\",
    \"price\": 1500.5,
    \"status\": \"pending\",
    \"starts_at\": \"2026-01-01\",
    \"ends_at\": \"2026-12-31\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/customers/1/services"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "customer_id": 1,
    "name": "Personal Loan",
    "description": "Monthly instalments over twelve months.",
    "price": 1500.5,
    "status": "pending",
    "starts_at": "2026-01-01",
    "ends_at": "2026-12-31"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-customers--customer_id--services">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 43,
        &quot;customer_id&quot;: 51,
        &quot;name&quot;: &quot;Business Account&quot;,
        &quot;description&quot;: &quot;Et animi quos velit et fugiat.&quot;,
        &quot;price&quot;: &quot;5643.52&quot;,
        &quot;status&quot;: &quot;pending&quot;,
        &quot;starts_at&quot;: &quot;2025-08-27&quot;,
        &quot;ends_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;customer&quot;: {
            &quot;id&quot;: 51,
            &quot;name&quot;: &quot;Jermaine Tillman&quot;,
            &quot;email&quot;: &quot;gilbert32@example.com&quot;,
            &quot;phone&quot;: &quot;+201090933724&quot;,
            &quot;address&quot;: &quot;41881 Leo Pine Apt. 627, South Isidrostad&quot;,
            &quot;date_of_birth&quot;: &quot;1990-02-23&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Customer not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-customers--customer_id--services" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-customers--customer_id--services"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-customers--customer_id--services"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-customers--customer_id--services" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-customers--customer_id--services">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-customers--customer_id--services" data-method="POST"
      data-path="api/v1/customers/{customer_id}/services"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-customers--customer_id--services', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-customers--customer_id--services"
                    onclick="tryItOut('POSTapi-v1-customers--customer_id--services');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-customers--customer_id--services"
                    onclick="cancelTryOut('POSTapi-v1-customers--customer_id--services');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-customers--customer_id--services"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/customers/{customer_id}/services</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="1"
               data-component="url">
    <br>
<p>The id of the customer. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="1"
               data-component="body">
    <br>
<p>The customer who owns the service. Required on POST /services; on POST /customers/{customer}/services the owner comes from the URL and sending this field is rejected. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="Personal Loan"
               data-component="body">
    <br>
<p>What the service is called. Must not be greater than 255 characters. Example: <code>Personal Loan</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="Monthly instalments over twelve months."
               data-component="body">
    <br>
<p>Longer description of the service. Must not be greater than 2000 characters. Example: <code>Monthly instalments over twelve months.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="1500.5"
               data-component="body">
    <br>
<p>Price of the service. Stored as DECIMAL(12,2) and returned as a string so no precision is lost. Must be at least 0. Must not be greater than 9999999999. Example: <code>1500.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="pending"
               data-component="body">
    <br>
<p>One of: pending, active, completed, cancelled. Defaults to pending. Example: <code>pending</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>pending</code></li> <li><code>active</code></li> <li><code>completed</code></li> <li><code>cancelled</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>starts_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="starts_at"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="2026-01-01"
               data-component="body">
    <br>
<p>The day the service starts. Must be a valid date. Example: <code>2026-01-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ends_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ends_at"                data-endpoint="POSTapi-v1-customers--customer_id--services"
               value="2026-12-31"
               data-component="body">
    <br>
<p>The day the service ends. Must not be earlier than starts_at; on PATCH it is compared against the stored starts_at when the payload omits it. Must be a valid date. Example: <code>2026-12-31</code></p>
        </div>
        </form>

                    <h2 id="services-GETapi-v1-services">List all services</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Repeated calls with the same query string are served from the cache until a service or
customer changes. Each service carries its customer.</p>

<span id="example-requests-GETapi-v1-services">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://moneyflex.test/api/v1/services?search=loan&amp;sort=created_at&amp;direction=desc&amp;per_page=15&amp;page=1&amp;status=active&amp;customer_id=1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/services"
);

const params = {
    "search": "loan",
    "sort": "created_at",
    "direction": "desc",
    "per_page": "15",
    "page": "1",
    "status": "active",
    "customer_id": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-services">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 44,
            &quot;customer_id&quot;: 52,
            &quot;name&quot;: &quot;Business Account&quot;,
            &quot;description&quot;: &quot;Et animi quos velit et fugiat.&quot;,
            &quot;price&quot;: &quot;5643.52&quot;,
            &quot;status&quot;: &quot;pending&quot;,
            &quot;starts_at&quot;: &quot;2025-08-27&quot;,
            &quot;ends_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;customer&quot;: {
                &quot;id&quot;: 52,
                &quot;name&quot;: &quot;Jermaine Tillman&quot;,
                &quot;email&quot;: &quot;hirthe.theo@example.com&quot;,
                &quot;phone&quot;: &quot;+201590214902&quot;,
                &quot;address&quot;: &quot;334 Fritsch Knoll, Careymouth&quot;,
                &quot;date_of_birth&quot;: &quot;2006-04-10&quot;,
                &quot;status&quot;: &quot;active&quot;,
                &quot;notes&quot;: null,
                &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
            }
        },
        {
            &quot;id&quot;: 45,
            &quot;customer_id&quot;: 53,
            &quot;name&quot;: &quot;Invoice Financing&quot;,
            &quot;description&quot;: &quot;Non facere tempora ex voluptatem laboriosam praesentium.&quot;,
            &quot;price&quot;: &quot;3097.29&quot;,
            &quot;status&quot;: &quot;pending&quot;,
            &quot;starts_at&quot;: &quot;2026-07-07&quot;,
            &quot;ends_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;customer&quot;: {
                &quot;id&quot;: 53,
                &quot;name&quot;: &quot;Prof. Annabelle Kshlerin&quot;,
                &quot;email&quot;: &quot;micaela88@example.org&quot;,
                &quot;phone&quot;: &quot;+201445892203&quot;,
                &quot;address&quot;: &quot;27905 Fahey Wells, North Florenceberg&quot;,
                &quot;date_of_birth&quot;: &quot;1964-10-14&quot;,
                &quot;status&quot;: &quot;active&quot;,
                &quot;notes&quot;: null,
                &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
            }
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;/?page=1&quot;,
        &quot;last&quot;: &quot;/?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;/&quot;,
        &quot;per_page&quot;: 15,
        &quot;to&quot;: 2,
        &quot;total&quot;: 2
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-services" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-services"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-services"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-services" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-services">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-services" data-method="GET"
      data-path="api/v1/services"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-services', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-services"
                    onclick="tryItOut('GETapi-v1-services');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-services"
                    onclick="cancelTryOut('GETapi-v1-services');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-services"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/services</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-services"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-v1-services"
               value="loan"
               data-component="query">
    <br>
<p>Match against name or description. LIKE wildcards are escaped, so "50%" looks for a literal percent sign. Must not be greater than 255 characters. Example: <code>loan</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>sort</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="sort"                data-endpoint="GETapi-v1-services"
               value="created_at"
               data-component="query">
    <br>
<p>Column to sort by. One of: id, name, price, status, starts_at, created_at. Example: <code>created_at</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>id</code></li> <li><code>name</code></li> <li><code>price</code></li> <li><code>status</code></li> <li><code>starts_at</code></li> <li><code>created_at</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>direction</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="direction"                data-endpoint="GETapi-v1-services"
               value="desc"
               data-component="query">
    <br>
<p>Sort direction. Example: <code>desc</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>asc</code></li> <li><code>desc</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-services"
               value="15"
               data-component="query">
    <br>
<p>Results per page, 1 to 100. Must be at least 1. Must not be greater than 100. Example: <code>15</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-services"
               value="1"
               data-component="query">
    <br>
<p>Page number. Must be at least 1. Example: <code>1</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="GETapi-v1-services"
               value="active"
               data-component="query">
    <br>
<p>Filter by status. One of: pending, active, completed, cancelled. Example: <code>active</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>pending</code></li> <li><code>active</code></li> <li><code>completed</code></li> <li><code>cancelled</code></li></ul>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="GETapi-v1-services"
               value="1"
               data-component="query">
    <br>
<p>Only services belonging to this customer. Ignored on the nested /customers/{customer}/services route, which is already scoped. Must match an existing stored value. Example: <code>1</code></p>
            </div>
                </form>

                    <h2 id="services-POSTapi-v1-services">Create a service</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>customer_id is required here. To create a service for a customer you already have, use
POST /customers/{customer}/services instead.</p>

<span id="example-requests-POSTapi-v1-services">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://moneyflex.test/api/v1/services" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"customer_id\": 1,
    \"name\": \"Personal Loan\",
    \"description\": \"Monthly instalments over twelve months.\",
    \"price\": 1500.5,
    \"status\": \"pending\",
    \"starts_at\": \"2026-01-01\",
    \"ends_at\": \"2026-12-31\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/services"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "customer_id": 1,
    "name": "Personal Loan",
    "description": "Monthly instalments over twelve months.",
    "price": 1500.5,
    "status": "pending",
    "starts_at": "2026-01-01",
    "ends_at": "2026-12-31"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-services">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 46,
        &quot;customer_id&quot;: 54,
        &quot;name&quot;: &quot;Business Account&quot;,
        &quot;description&quot;: &quot;Et animi quos velit et fugiat.&quot;,
        &quot;price&quot;: &quot;5643.52&quot;,
        &quot;status&quot;: &quot;pending&quot;,
        &quot;starts_at&quot;: &quot;2025-08-27&quot;,
        &quot;ends_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;customer&quot;: {
            &quot;id&quot;: 54,
            &quot;name&quot;: &quot;Jermaine Tillman&quot;,
            &quot;email&quot;: &quot;leo34@example.net&quot;,
            &quot;phone&quot;: &quot;+201901221627&quot;,
            &quot;address&quot;: &quot;45058 Bailee Rue, South Matildaburgh&quot;,
            &quot;date_of_birth&quot;: &quot;1972-08-06&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-services" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-services"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-services"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-services" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-services">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-services" data-method="POST"
      data-path="api/v1/services"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-services', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-services"
                    onclick="tryItOut('POSTapi-v1-services');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-services"
                    onclick="cancelTryOut('POSTapi-v1-services');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-services"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/services</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-services"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-services"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="POSTapi-v1-services"
               value="1"
               data-component="body">
    <br>
<p>The customer who owns the service. Required on POST /services; on POST /customers/{customer}/services the owner comes from the URL and sending this field is rejected. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-services"
               value="Personal Loan"
               data-component="body">
    <br>
<p>What the service is called. Must not be greater than 255 characters. Example: <code>Personal Loan</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-v1-services"
               value="Monthly instalments over twelve months."
               data-component="body">
    <br>
<p>Longer description of the service. Must not be greater than 2000 characters. Example: <code>Monthly instalments over twelve months.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="POSTapi-v1-services"
               value="1500.5"
               data-component="body">
    <br>
<p>Price of the service. Stored as DECIMAL(12,2) and returned as a string so no precision is lost. Must be at least 0. Must not be greater than 9999999999. Example: <code>1500.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="POSTapi-v1-services"
               value="pending"
               data-component="body">
    <br>
<p>One of: pending, active, completed, cancelled. Defaults to pending. Example: <code>pending</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>pending</code></li> <li><code>active</code></li> <li><code>completed</code></li> <li><code>cancelled</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>starts_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="starts_at"                data-endpoint="POSTapi-v1-services"
               value="2026-01-01"
               data-component="body">
    <br>
<p>The day the service starts. Must be a valid date. Example: <code>2026-01-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ends_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ends_at"                data-endpoint="POSTapi-v1-services"
               value="2026-12-31"
               data-component="body">
    <br>
<p>The day the service ends. Must not be earlier than starts_at; on PATCH it is compared against the stored starts_at when the payload omits it. Must be a valid date. Example: <code>2026-12-31</code></p>
        </div>
        </form>

                    <h2 id="services-GETapi-v1-services--id-">View a service</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Cached until the service or its customer changes.</p>
<p>The model is looked up inside the cache callback rather than through route model binding,
so a cache hit costs no database query at all. The route constrains {service} to digits.</p>

<span id="example-requests-GETapi-v1-services--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://moneyflex.test/api/v1/services/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/services/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-services--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 47,
        &quot;customer_id&quot;: 55,
        &quot;name&quot;: &quot;Personal Loan&quot;,
        &quot;description&quot;: &quot;Quidem nostrum qui commodi incidunt iure odit.&quot;,
        &quot;price&quot;: &quot;1208.67&quot;,
        &quot;status&quot;: &quot;pending&quot;,
        &quot;starts_at&quot;: &quot;2025-10-11&quot;,
        &quot;ends_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;customer&quot;: {
            &quot;id&quot;: 55,
            &quot;name&quot;: &quot;Miss Marianna Predovic&quot;,
            &quot;email&quot;: &quot;christian51@example.com&quot;,
            &quot;phone&quot;: &quot;+201643106432&quot;,
            &quot;address&quot;: &quot;5024 Pauline Fort Suite 083, Wisokybury&quot;,
            &quot;date_of_birth&quot;: &quot;1999-09-25&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Service not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-services--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-services--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-services--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-services--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-services--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-services--id-" data-method="GET"
      data-path="api/v1/services/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-services--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-services--id-"
                    onclick="tryItOut('GETapi-v1-services--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-services--id-"
                    onclick="cancelTryOut('GETapi-v1-services--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-services--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/services/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-services--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-v1-services--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the service. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="services-PUTapi-v1-services--id-">Update a service</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Send only the fields you want to change; PUT and PATCH behave identically. Passing
customer_id moves the service to another customer.</p>

<span id="example-requests-PUTapi-v1-services--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://moneyflex.test/api/v1/services/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"customer_id\": 1,
    \"name\": \"Personal Loan\",
    \"description\": \"Monthly instalments over twelve months.\",
    \"price\": 1500.5,
    \"status\": \"pending\",
    \"starts_at\": \"2026-01-01\",
    \"ends_at\": \"2026-12-31\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/services/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "customer_id": 1,
    "name": "Personal Loan",
    "description": "Monthly instalments over twelve months.",
    "price": 1500.5,
    "status": "pending",
    "starts_at": "2026-01-01",
    "ends_at": "2026-12-31"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-services--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 48,
        &quot;customer_id&quot;: 56,
        &quot;name&quot;: &quot;Business Account&quot;,
        &quot;description&quot;: &quot;Et animi quos velit et fugiat.&quot;,
        &quot;price&quot;: &quot;5643.52&quot;,
        &quot;status&quot;: &quot;pending&quot;,
        &quot;starts_at&quot;: &quot;2025-08-27&quot;,
        &quot;ends_at&quot;: null,
        &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
        &quot;customer&quot;: {
            &quot;id&quot;: 56,
            &quot;name&quot;: &quot;Jermaine Tillman&quot;,
            &quot;email&quot;: &quot;pfritsch@example.com&quot;,
            &quot;phone&quot;: &quot;+201248669606&quot;,
            &quot;address&quot;: &quot;4351 Keely Wells, Lefflerhaven&quot;,
            &quot;date_of_birth&quot;: &quot;1958-03-16&quot;,
            &quot;status&quot;: &quot;active&quot;,
            &quot;notes&quot;: null,
            &quot;created_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T20:55:19.000000Z&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Service not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-v1-services--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-v1-services--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-services--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-services--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-services--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-v1-services--id-" data-method="PUT"
      data-path="api/v1/services/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-services--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-services--id-"
                    onclick="tryItOut('PUTapi-v1-services--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-services--id-"
                    onclick="cancelTryOut('PUTapi-v1-services--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-services--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/services/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/services/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-services--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-services--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the service. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>customer_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="customer_id"                data-endpoint="PUTapi-v1-services--id-"
               value="1"
               data-component="body">
    <br>
<p>The customer who owns the service. Required on POST /services; on POST /customers/{customer}/services the owner comes from the URL and sending this field is rejected. Must match an existing stored value. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-v1-services--id-"
               value="Personal Loan"
               data-component="body">
    <br>
<p>What the service is called. Must not be greater than 255 characters. Example: <code>Personal Loan</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-v1-services--id-"
               value="Monthly instalments over twelve months."
               data-component="body">
    <br>
<p>Longer description of the service. Must not be greater than 2000 characters. Example: <code>Monthly instalments over twelve months.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="PUTapi-v1-services--id-"
               value="1500.5"
               data-component="body">
    <br>
<p>Price of the service. Stored as DECIMAL(12,2) and returned as a string so no precision is lost. Must be at least 0. Must not be greater than 9999999999. Example: <code>1500.5</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="status"                data-endpoint="PUTapi-v1-services--id-"
               value="pending"
               data-component="body">
    <br>
<p>One of: pending, active, completed, cancelled. Defaults to pending. Example: <code>pending</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>pending</code></li> <li><code>active</code></li> <li><code>completed</code></li> <li><code>cancelled</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>starts_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="starts_at"                data-endpoint="PUTapi-v1-services--id-"
               value="2026-01-01"
               data-component="body">
    <br>
<p>The day the service starts. Must be a valid date. Example: <code>2026-01-01</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ends_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ends_at"                data-endpoint="PUTapi-v1-services--id-"
               value="2026-12-31"
               data-component="body">
    <br>
<p>The day the service ends. Must not be earlier than starts_at; on PATCH it is compared against the stored starts_at when the payload omits it. Must be a valid date. Example: <code>2026-12-31</code></p>
        </div>
        </form>

                    <h2 id="services-DELETEapi-v1-services--id-">Delete a service</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-services--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://moneyflex.test/api/v1/services/1" \
    --header "Authorization: Basic {YOUR_EMAIL}:{YOUR_PASSWORD}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://moneyflex.test/api/v1/services/1"
);

const headers = {
    "Authorization": "Basic {YOUR_EMAIL}:{YOUR_PASSWORD}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-services--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Service deleted.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Service not found):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Resource not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-v1-services--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-v1-services--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-services--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-services--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-services--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-v1-services--id-" data-method="DELETE"
      data-path="api/v1/services/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-services--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-services--id-"
                    onclick="tryItOut('DELETEapi-v1-services--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-services--id-"
                    onclick="cancelTryOut('DELETEapi-v1-services--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-services--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/services/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-services--id-"
               value="Basic {YOUR_EMAIL}:{YOUR_PASSWORD}"
               data-component="header">
    <br>
<p>Example: <code>Basic {YOUR_EMAIL}:{YOUR_PASSWORD}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-services--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-services--id-"
               value="1"
               data-component="url">
    <br>
<p>The id of the service. Example: <code>1</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
