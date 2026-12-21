<img src="assets/supabird-icon-512.png" alt="SupaBird" width="96">

# SupaBird for GitHub Copilot

[SupaBird](https://supabird.io) is your social media growth agent. It supports all major social media platforms: X, LinkedIn, Threads, Bluesky, Instagram and TikTok. This plugin connects Copilot to your SupaBird account and teaches it four workflows.

**SupaBird is a paid service.** You need a Pro or trial account, and some actions use credits from your SupaBird wallet.

## Skills

| Skill | What Copilot does |
| --- | --- |
| `announce-repo-update` | Reads a release, changelog or merged pull requests in your repository and drafts posts about what changed |
| `schedule-social-post` | Checks connected accounts, shows the final text, time and time zone, and schedules only after you say yes |
| `plan-social-week` | Looks at free posting slots, the queue and drafts, then proposes a week of posts |
| `review-social-performance` | Reads your reports and suggests what to post next |

## Requirements

- A SupaBird Pro or trial account: [supabird.io](https://supabird.io)
- Your social accounts connected in SupaBird under Account, My Socials

## Sign-in

The server is `https://api.supabird.io/mcp` and uses OAuth. Sign in with your SupaBird account when your client asks. No API key goes into the plugin.

## Safety

Each skill asks for your approval before anything is scheduled, cancelled or changed, and before a tool that uses credits.

[Privacy](https://supabird.io/privacy) · [Terms](https://supabird.io/terms) · [Docs](https://github.com/Farid18baku/supabird-mcp#readme)
