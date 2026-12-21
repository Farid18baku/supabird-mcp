# SupaBird for Google Antigravity

SupaBird is your social media growth agent. Find viral content, write in your voice and schedule posts across all major social platforms (X, LinkedIn, Threads, Bluesky, Instagram, TikTok) from Antigravity.

This plugin adds:

- the SupaBird remote MCP server (`https://api.supabird.io/mcp`, Streamable HTTP, OAuth 2.1 with PKCE), 67 tools
- one skill, `supabird`, that tells the agent how to draft, schedule and review posts, and to ask you before anything is posted, changed or charged

It has no hooks, no binaries and no local code.

## Requirements

A SupaBird account ([start a free trial](https://x.supabird.io/auth)). Usage is paid from your SupaBird credit wallet: viral content search $0.25, engage search $0.05, one idea $0.01, posting and cross-posting free (except X, $0.03 per post). The agent shows the cost and asks before every paid call.

## Install

Straight from GitHub (works now):

```bash
agy plugin install https://github.com/Farid18baku/supabird-mcp/tree/main/plugins/antigravity
```

From the Antigravity plugin catalog (works once SupaBird is published there):

```bash
agy plugin install supabird@antigravity-plugins-partners
```

## Sign in

- **Antigravity CLI:** run `/mcp`, choose `supabird`, pick **Authenticate**, approve in your browser and paste the code it shows.
- **Antigravity App / IDE:** open Customizations → Installed → MCP Servers and click **Authenticate** next to `supabird`.

## Try

- "Use SupaBird to find viral posts about AI agents from this week and draft 3 posts in my style"
- "Show my SupaBird scheduled posts and my free posting slots for this week"
- "Use SupaBird to review how my posts performed yesterday and suggest what to post next"

## Links

- Tool list and other clients: https://github.com/Farid18baku/supabird-mcp#readme
- Help pages: https://github.com/Farid18baku/supabird-mcp/blob/main/docs/integrations/README.md
- Privacy: https://supabird.io/privacy · Terms: https://supabird.io/terms
- Support: farid@supabird.io
