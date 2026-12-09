# AI Spending Limits

Every draft from the AI writer is paid with your own OpenAI or Anthropic key, which you add in Settings > Connectors. DigiFlash Pro keeps that spending under limits you set, so a mistake or a request that repeats stops at those limits.

### Daily and monthly limits

Set them in Appearance > DigiFlash > AI writer, under Spending limits. The daily limit starts at $2 and goes up to $50, and the monthly limit starts at $20 and goes up to $200. A limit can never be turned off. The same screen shows what your site spent today and this month.

When a limit is reached, the writer stops for the whole site and the editor shows a message. It writes again the next day or the next month, or as soon as an administrator raises the limit.

### How spending is counted

Before each draft, DigiFlash Pro sets aside the most that draft could cost with the chosen model. When the answer arrives, it replaces that amount with the tokens the provider billed. If no answer arrives, after a timeout for instance, the full amount stays counted because the provider may still have billed it. An error answer from the provider counts nothing.

The amount is set aside in one database step, so two drafts started at the same second can't both slip past a limit. Amounts are estimates from the published prices of each provider, and the dashboard of your provider shows the exact figure.

### Other limits

Each person can start 20 drafts an hour, and the whole site 10 drafts a minute. Developers can change the hourly number with the digiflash_ai_hourly_limit filter. A value of 0 removes the hourly limit for each person, while the site limits and the spending limits always apply.

### Models in the list

The Pro models of OpenAI, such as gpt-5.5-pro, no longer appear in the model list, since one long draft with them can cost close to $3. If a draft with the chosen model could cost more than your daily limit, the editor says so and suggests a smaller model or a higher limit.
