---
name: supabird
description: >-
  Use SupaBird's MCP tools to draft, schedule, and review social media posts.
  Use when the user wants to find post ideas or viral posts, write posts in
  their own style, schedule or cross-post content, check drafts and posting
  slots, or review post performance. Don't use for general software
  engineering, local file editing, or non-SupaBird social API integrations.
---

# SupaBird

SupaBird is a social media growth agent. Its MCP tools work on the user's own SupaBird account: they draft, schedule and review posts, and they never publish on their own. Posts are made on X first and can be cross-posted to the user's other connected networks.

## Sign-in

Authentication is OAuth with the user's SupaBird account (free trial available). Never ask for passwords or keys in the chat. If a SupaBird tool fails with an authentication error, tell the user how to sign in on the surface they use:

- **Antigravity CLI:** run `/mcp`, pick `supabird`, choose Authenticate, approve in the browser and paste the code back.
- **Antigravity App / IDE:** open Customizations, then Installed, then MCP Servers, and click Authenticate next to `supabird`.
- **Other clients:** open the client's MCP server list and sign in to `supabird` there.

## Credits: what costs money

SupaBird usage is paid from the user's SupaBird credit wallet (1 credit = $0.01). Read-only tools that list the user's own data (drafts, saved ideas, scheduled posts, slots, connected socials, reports) are not on the paid list below.

| Action | Tools | Price |
| --- | --- | --- |
| Viral content search | `search_tweets` | $0.25 per search |
| Engage search (posts to reply to) | `search_tweets` | $0.05 per search |
| Idea generation | `generate_ideas`, `generate_ideas_from_posts` | $0.01 per idea generated (10 ideas = $0.10) |
| Posts from a video | `generate_posts_from_video` | charged per call from the wallet; if you cannot state the exact amount, say so |
| Writing and rewriting | `write_in_my_style`, `write_in_supabird_style`, `write_like_my_creators`, `write_like_creator` | charged per call from the wallet; if you cannot state the exact amount, say so |
| Learning a creator's style | `learn_creator_style` | charged per call from the wallet; if you cannot state the exact amount, say so |
| Posting and cross-posting | `schedule_post`, `schedule_saved_post`, `cross_post` | Free (except X, $0.03 per post) |
| Reading an X article | `get_article` | charged per article from the wallet |

**Paid-tool gate.** Before every call to `search_tweets`, `generate_ideas`, `generate_ideas_from_posts`, `generate_posts_from_video`, `write_in_my_style`, `write_in_supabird_style`, `write_like_my_creators`, `write_like_creator`, `learn_creator_style` or `get_article`:

1. Tell the user which tool you are about to call, with its parameters (the search prompt, the topic or text, the creator, the video URL) and the count (number of searches, ideas or drafts).
2. Show the estimated credit cost from the table (count times price). Where the table has no fixed price, say that the call spends credits and that you cannot give the exact amount.
3. Wait for an explicit yes. A yes covers only the calls you listed. Ask again before any further paid call, including a retry with different parameters.

Never run several searches or idea jobs for one request unless the user approved that number.

## Rules that apply to every task

1. **Confirm before anything goes out or changes.** Wait for an explicit yes before each of these calls, after showing exactly what will happen:
   - `schedule_post`, `schedule_saved_post`, `cross_post`, `unschedule_post`: the exact post text, the date and time, the networks, and the credit cost. If the call posts or schedules a post on X, say that posting to X costs $0.03. If it also posts or cross-posts to other networks (`also_post_to`, `cross_post`), add that the other networks are free. `unschedule_post` is free.
   - `add_posting_slot`, `update_posting_slot`, `remove_posting_slot`: the slot being added, changed or removed, with its day and time (for an update, the old and the new values).
   - `save_content_machine_post`: the post being saved to the user's library (author and text).
   - `learn_creator_style`: the creator whose style will be learned and added to the user's account, together with the credit cost (see the paid-tool gate).
2. **Ask for what is missing.** Several tools need inputs the user has not given (draft count, length, writing style, who can see a TikTok post). Ask once instead of guessing defaults.
3. **Show tool output as returned.** Display post text, reports and links in full. Do not shorten or rewrite them. After a post is scheduled or published, show the `published_urls` as links.
4. **Long jobs, bounded polling.** If a tool returns `status: "running"` with a `job_id`, call `check_job_status` with that `job_id` about every 10 seconds instead of calling the original tool again. Idea generation returns a `job_id` too: poll `check_ideas_status` the same way. Stop after about 3 minutes (18 checks) if the job is still not `completed` or `failed`: tell the user it is still running, give the `job_id`, and ask whether to keep checking. Never poll without a limit, and never start the job again to speed it up (that would be charged twice).
5. **Several brands.** Call `list_social_sets` when the user may have more than one set. With one set, do not mention sets. With several and no set named, ask which one before scheduling.
6. **Do not claim what did not happen.** If a network is not connected, needs a reconnect, or is over its character limit, say it was skipped. Accounts are connected in the SupaBird app under Account, My Socials; the tools cannot connect them.

## Draft

- **Find ideas and inspiration:** `search_tweets` takes the user's request in plain words as `prompt` (do not turn it into search operators). `generate_ideas` needs four answers first: writing style (`myStyle` or `creators`), idea source (`user` or `creator`), how many ideas (5 to 20) and creator usernames when a creator is involved. `generate_posts_from_video` writes posts from a YouTube video. All of these pass the paid-tool gate first; then poll `check_ideas_status` within the limit in rule 4.
- **Write a post:** `write_in_my_style` (the user's own voice), `write_in_supabird_style` (their voice plus saved creator patterns), `write_like_my_creators` and `write_like_creator` (another creator's voice). Ask for the topic or text, the number of drafts (1 to 5), the length and whether the formatting is standard or punchy, then pass the paid-tool gate. Present every draft in full and let the user pick or edit. When the user wants someone else's post as inspiration, write an original post from it and never present another person's post as theirs.
- **Reuse saved work:** `get_drafts` lists saved drafts, `get_saved_ideas` lists saved ideas, `get_content_machine_feed` shows the posts SupaBird picked for the user today. Saving one with `save_content_machine_post` needs a yes first (rule 1).

## Schedule

1. Call `get_connected_socials` first when the user names a network or says "everywhere", so you only target networks that are ready. Instagram needs an image or video. TikTok needs one video or JPEG/WebP photos. Neither supports threads.
2. Pick the time. `get_posting_slots` shows free, filled and past slots, and the user can choose one of them. Never invent slot times. For a draft or saved idea, `schedule_saved_post` accepts a `scheduled_date` or `next_free_slot: true`. Changing the calendar itself (`add_posting_slot`, `update_posting_slot`, `remove_posting_slot`) needs a yes first (rule 1).
3. For a new post use `schedule_post`. It posts to X only unless the user asked for other networks, in which case pass `also_post_to`. Use `platform_texts` for a shorter caption on a network with a lower limit.
4. Media: `schedule_post` takes public image URLs. When it returns `needs_upload_link`, show the upload link to the user and wait, or use `create_image_upload` / `create_video_upload`. Do not put file contents in the arguments.
5. Before cross-posting to TikTok, ask who can see the post and whether it promotes the user's brand, and pass the answers. Never choose that for them.
6. To add networks to a post that is already queued, use `cross_post` with the post's `_id` from `get_scheduled_posts`.

## Review

- **What is queued:** `get_scheduled_posts`. To cancel, `unschedule_post` with the post's `_id` (the post goes back to Drafts), only after the user asks.
- **Yesterday or a given day:** `get_daily_performance_report` (optionally with a `local_date`).
- **What works over time:** `get_overview_analytics`. If it reports that no overview exists yet, tell the user to open Analytics in the SupaBird app.
- **What to do today:** `get_daily_tasks`, then offer to help with the tasks using the other tools. Do not mark tasks complete yourself (`complete_daily_task` only when the user says a task is done).
- **Posts worth replying to:** `search_tweets` for the topic (paid-tool gate), or `get_list_tweets` and `get_community_tweets` followed by `filter_posts`. SupaBird's tools find and rank posts; the user writes and sends the replies.

## Example requests

- "Find viral posts about building in public and write two of them in my style." Say that one `search_tweets` search costs $0.25 and wait for a yes. Then ask for length and formatting, state that `write_in_my_style` for 2 drafts spends credits, and wait for a yes before calling it.
- "Schedule this for tomorrow at 9 and also put it on LinkedIn." Use `get_connected_socials`, confirm the text, time and networks, say that posting to X costs $0.03 and LinkedIn is free, wait for a yes, then `schedule_post` with `also_post_to`.
- "Add a 6 pm slot on weekdays." Show the slots that would be added (days and time), wait for a yes, then `add_posting_slot`.
- "How did my posts do yesterday?" Use `get_daily_performance_report`.
- "What is in my queue this week?" Use `get_scheduled_posts` and `get_posting_slots`.
