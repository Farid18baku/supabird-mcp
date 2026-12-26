# Use SupaBird with Strands Agents

[SupaBird](https://supabird.io) is a social media growth agent for X, LinkedIn, Threads, Bluesky, Instagram and TikTok. This guide connects a [Strands Agents](https://strandsagents.com) Python agent to the SupaBird MCP server at `https://api.supabird.io/mcp`, so the agent can read your calendar, drafts and reports, write in your style and schedule posts.

SupaBird is a paid app with a free trial; there is no free plan. Some actions use credits from your SupaBird wallet.

## Requirements

- Python 3.10 or later
- A paid [SupaBird](https://supabird.io) account (or its free trial) with your social accounts connected
- A model for Strands. The default is Amazon Bedrock, which needs AWS credentials with model access. See the [model providers](https://strandsagents.com/docs/user-guide/concepts/model-providers/) for others.
- A browser on the same machine, and local port 3030 free for the sign-in redirect

## Install

```bash
python -m pip install strands-agents "mcp>=2"
```

## Connect

The server uses OAuth, so there is no API key. Save this as `supabird_agent.py`:

```python
import asyncio
import webbrowser
from http.server import BaseHTTPRequestHandler, HTTPServer
from urllib.parse import parse_qs, urlparse

from mcp.client.auth import OAuthClientProvider, TokenStorage
from mcp.shared.auth import AuthorizationCodeResult, OAuthClientMetadata
from strands import Agent
from strands.tools.mcp import MCPClient

SERVER_URL = "https://api.supabird.io/mcp"
REDIRECT_URI = "http://localhost:3030/callback"


class MemoryTokenStorage(TokenStorage):
    """Keeps tokens in memory, so you sign in once per run."""

    def __init__(self):
        self.tokens = None
        self.client_info = None

    async def get_tokens(self):
        return self.tokens

    async def set_tokens(self, tokens):
        self.tokens = tokens

    async def get_client_info(self):
        return self.client_info

    async def set_client_info(self, client_info):
        self.client_info = client_info


async def open_sign_in(url):
    print(f"Sign in to SupaBird: {url}")
    webbrowser.open(url)


def receive_redirect():
    """Waits on localhost for the browser to come back from the sign-in page."""
    params = {}

    class Handler(BaseHTTPRequestHandler):
        def do_GET(self):
            url = urlparse(self.path)
            if url.path == "/callback":
                params.update({k: v[0] for k, v in parse_qs(url.query).items()})
            self.send_response(200)
            self.send_header("Content-Type", "text/plain")
            self.end_headers()
            self.wfile.write(b"You can close this tab.")

        def log_message(self, *args):
            pass

    with HTTPServer(("localhost", 3030), Handler) as server:
        while "code" not in params and "error" not in params:
            server.handle_request()
    if "error" in params:
        raise RuntimeError(f"Sign-in failed: {params['error']}")
    return AuthorizationCodeResult(
        code=params["code"], state=params.get("state"), iss=params.get("iss")
    )


async def wait_for_sign_in():
    return await asyncio.to_thread(receive_redirect)


oauth = OAuthClientProvider(
    server_url=SERVER_URL,
    client_metadata=OAuthClientMetadata(
        client_name="Strands agent",
        redirect_uris=[REDIRECT_URI],
        grant_types=["authorization_code", "refresh_token"],
        response_types=["code"],
        token_endpoint_auth_method="none",
        scope="mcp",
    ),
    storage=MemoryTokenStorage(),
    redirect_handler=open_sign_in,
    callback_handler=wait_for_sign_in,
)

# The tools this agent can call. Remove the list to expose everything.
TOOLS = [
    "get_connected_socials",
    "get_posting_slots",
    "get_drafts",
    "get_scheduled_posts",
    "get_daily_performance_report",
    "write_in_my_style",
    "schedule_post",
    "unschedule_post",
]

INSTRUCTION = (
    "You manage the user's social media posts with SupaBird. Before scheduling, "
    "cancelling or writing with a tool that uses credits, show what you are about "
    "to do, including the post text, networks, time and time zone, and wait for "
    "the user to say yes."
)

supabird = MCPClient(
    url=SERVER_URL,
    auth_provider=oauth,
    startup_timeout=300,  # leaves time to sign in on the first run
    tool_filters={"allowed": TOOLS},
)

if __name__ == "__main__":
    with supabird:
        agent = Agent(tools=supabird.list_tools_sync(), system_prompt=INSTRUCTION)
        print("Ask SupaBird something (empty line to quit).")
        while question := input("> "):
            agent(question)
            print()
```

Run it:

```bash
python supabird_agent.py
```

A browser tab opens for you to sign in to SupaBird (approve access if it asks). The terminal also prints the sign-in address. Tokens stay in memory, so you sign in again after a restart.

Try: `Which social accounts are connected, and which posting slots are free this week?`

## Tools in this example

| Tool | What it does |
| --- | --- |
| `get_connected_socials` | Connected accounts, their status and character limits |
| `get_posting_slots` | Free, filled and past posting slots |
| `get_drafts` | Saved drafts |
| `get_scheduled_posts` | Queued posts |
| `get_daily_performance_report` | Performance report for a day |
| `write_in_my_style` | Drafts in your own style (uses credits) |
| `schedule_post` | Schedule a post on X, with optional cross-posting (uses credits) |
| `unschedule_post` | Cancel a queued post |

Remove `tool_filters` to give the agent every tool the server offers. The system prompt asks the model to get your approval before it schedules, cancels or spends credits. A prompt guides the model but does not enforce anything, so read each request before you approve it.

## Links

- [SupaBird MCP server](https://github.com/Farid18baku/supabird-mcp)
- [Privacy](https://supabird.io/privacy) · [Terms](https://supabird.io/terms)
