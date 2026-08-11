# Introduction

Customer and service management for MoneyFlex.

<aside>
    <strong>Base URL</strong>: <code>http://moneyflex.test</code>
</aside>

    Every endpoint lives under `/api/v1` and requires HTTP Basic Authentication.

    Responses are always JSON. A single record is wrapped in `data`; lists add `links` and `meta`
    for pagination. Validation failures return `422` with a `message` and an `errors` object keyed
    by field. Missing or wrong credentials return `401` with a `WWW-Authenticate: Basic` header.

    Service reads are cached and invalidated automatically whenever a service or its customer changes.

    <aside>Code examples for each endpoint are on the right (or in the content on mobile). Use the
    tabs to switch language.</aside>

