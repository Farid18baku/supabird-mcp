# SupaBird for Hermes Agent

Use your [SupaBird](https://supabird.io) account from Hermes: find posts and ideas, write in your voice, schedule and publish to your connected social accounts, answer comments and review performance.

SupaBird is a paid app with a free trial; there is no free plan. Many tools also spend SupaBird credits.

The plugin is configuration only: a connection to SupaBird's hosted MCP server and one skill. It runs no code on your computer.

## Install

```bash
hermes plugins install supabird --enable
hermes mcp login supabird
```

The second command prints a sign-in address and, where it can, opens it in your browser. Sign in to SupaBird and approve. Then start a new Hermes session, or run `/reload-mcp` in an open one.

Needs Hermes 1.0.0 or newer.

## What goes over the network

- Every SupaBird tool call, with its arguments (post text, search words, account names, links, settings), goes to `https://api.supabird.io/mcp`. Sign-in goes to `api.supabird.io` and `x.supabird.io`. Hermes identifies itself with its own public client document, hosted by Nous Research.
- To answer, SupaBird calls its own providers: AI models, data services that read public posts, and the social networks you connected.
- A file upload goes to an upload link that SupaBird issues. Images you pass by URL are fetched by SupaBird.
- Hermes stores the OAuth token in your Hermes home. The plugin reads no files or environment variables and sends no telemetry of its own.
- The tool list comes from SupaBird's server when Hermes connects, so it can change without a new plugin version.

## What it can do on your accounts

- Schedule, publish, cross-post, edit and unschedule **public** posts on your connected accounts.
- Send **public** replies to comments and posts.
- Change or delete things in your SupaBird account: drafts, posting slots, saved searches, comment rules, editing styles.
- Spend SupaBird credits.

## Approval

The plugin sets `trust: untrusted` for the server, so Hermes asks you before every SupaBird tool call, reads included, and blocks the call when nobody can answer (cron and other unattended runs). The prompt lets you allow a tool once, for the session or always. Choose "once" for anything that posts, schedules, replies, deletes or spends credits. If you turned Hermes approvals off, you are not asked.

The bundled skill also tells the agent to show you exactly what will happen, and its credit cost, and to wait for your yes.

## Remove

```bash
hermes mcp logout supabird
hermes plugins remove supabird
```

## Links

[Privacy](https://supabird.io/privacy) · [Terms](https://supabird.io/terms) · [Source](https://github.com/Farid18baku/supabird-mcp/tree/main/plugins/hermes) · Plugin files are MIT licensed; the SupaBird service is subject to its Terms.
