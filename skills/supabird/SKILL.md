---
name: supabird
description: Use SupaBird's MCP tools to draft, schedule and review social media posts. Use when the user wants to find post ideas or viral posts, write posts in their own style, schedule or cross-post a post, check their drafts and scheduled queue, or review how their posts performed.
---

# SupaBird

SupaBird is a social media growth agent. Its MCP tools work on the user's own SupaBird account: they draft, schedule and review posts, and they never publish on their own. Posts are made on X first and can be cross-posted to the user's other connected networks.

Authentication is OAuth. If a SupaBird tool fails with an authentication error, tell the user to run `/mcp`, pick `supabird` and sign in with their SupaBird account. Never ask for passwords or keys in the chat. SupaBird needs an account (free trial), and tool usage is paid from the account's credit wallet, so avoid running many searches or idea jobs the user did not ask for.

## Rules that apply to every task

1. **Confirm before anything goes out.** Show the exact post text, the date and time, and the networks, and wait for a yes before calling `schedule_post`, `schedule_saved_post`, `cross_post` or `unschedule_post`.
2. **Ask for what is missing.** Several tools need inputs the user has not given (draft count, length, writing style, who can see a TikTok post). Ask once instead of guessing defaults.
3. **Show tool output as returned.** Display post text, reports and links in full. Do not shorten or rewrite them. After a post is scheduled or published, show the `published_urls` as links.
4. **Long jobs.** If a tool returns `status: "running"` with a `job_id`, call `check_job_status` with that `job_id` (about every 10 seconds) instead of calling the original tool again. Idea generation returns a `job_id` too: poll `check_ideas_status` until it is `completed` or `failed`, which can take one to three minutes.
5. **Several brands.** Call `list_social_sets` when the user may have more than one set. With one set, do not mention sets. With several and no set named, ask which one before scheduling.
6. **Do not claim what did not happen.** If a network is not connected, needs a reconnect, or is over its character limit, say it was skipped. Accounts are connected in the SupaBird app under Account, My Socials; the tools cannot connect them.

## Draft

- **Find ideas and inspiration:** `search_tweets` takes the user's request in plain words as `prompt` (do not turn it into search operators). `generate_ideas` needs four answers first: writing style (`myStyle` or `creators`), idea source (`user` or `creator`), how many ideas (5 to 20) and creator usernames when a creator is involved. Then poll `check_ideas_status`.
- **Write a post:** `write_in_my_style` (the user's own voice), `write_in_supabird_style` (their voice plus saved creator patterns), `write_like_my_creators` and `write_like_creator` (another creator's voice). Ask for the topic or text, the number of drafts (1 to 5), the length and whether the formatting is standard or punchy. Present every draft in full and let the user pick or edit. When the user wants someone else's post as inspiration, write an original post from it and never present another person's post as theirs.
- **Reuse saved work:** `get_drafts` lists saved drafts, `get_saved_ideas` lists saved ideas.

## Schedule

1. Call `get_connected_socials` first when the user names a network or says "everywhere", so you only target networks that are ready. Instagram needs an image or video. TikTok needs one video or JPEG/WebP photos. Neither supports threads.
2. Pick the time. `get_posting_slots` shows free, filled and past slots, and the user can choose one of them. Never invent slot times. For a draft or saved idea, `schedule_saved_post` accepts a `scheduled_date` or `next_free_slot: true`.
3. For a new post use `schedule_post`. It posts to X only unless the user asked for other networks, in which case pass `also_post_to`. Use `platform_texts` for a shorter caption on a network with a lower limit.
4. Media: `schedule_post` takes public image URLs. When it returns `needs_upload_link`, show the upload link to the user and wait, or use `create_image_upload` / `create_video_upload`. Do not put file contents in the arguments.
5. Before cross-posting to TikTok, ask who can see the post and whether it promotes the user's brand, and pass the answers. Never choose that for them.
6. To add networks to a post that is already queued, use `cross_post` with the post's `_id` from `get_scheduled_posts`.

## Review

- **What is queued:** `get_scheduled_posts`. To cancel, `unschedule_post` with the post's `_id` (the post goes back to Drafts), only after the user asks.
- **Yesterday or a given day:** `get_daily_performance_report` (optionally with a `local_date`).
- **What works over time:** `get_overview_analytics`. If it reports that no overview exists yet, tell the user to open Analytics in the SupaBird app.
- **What to do today:** `get_daily_tasks`, then offer to help with the tasks using the other tools. Do not mark tasks complete yourself.
- **Posts worth replying to:** `search_tweets` for the topic, or `get_list_tweets` and `get_community_tweets` followed by `filter_posts`. SupaBird's tools find and rank posts; the user writes and sends the replies.

## Example requests

- "Find viral posts about building in public and write two of them in my style." Use `search_tweets`, ask for length and formatting, then `write_in_my_style`.
- "Schedule this for tomorrow at 9 and also put it on LinkedIn." Use `get_connected_socials`, confirm the text and time, then `schedule_post` with `also_post_to`.
- "How did my posts do yesterday?" Use `get_daily_performance_report`.
- "What is in my queue this week?" Use `get_scheduled_posts` and `get_posting_slots`.
