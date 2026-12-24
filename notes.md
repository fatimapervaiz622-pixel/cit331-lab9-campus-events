# Lab 9 notes

## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array? ...
2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list? ...
3. What is the PHP equivalent of JavaScript's map, filter and reduce? ...
4. What does usort need as its second argument, and what does <=> return? ...
5. Why is an array of records the same shape as JSON? ...

## Task 2: storage
1. What does LOCK_EX do and why does a web application need it? LOCK_EX acquires an exclusive lock on the file while writing, preventing two simultaneous requests from corrupting or overwriting each other's data.
2. What does loadEvents return when the file is damaged? Why not let the error show? It returns an empty array `[]` instead of crashing, so visitors never see raw server errors or file paths.
3. Why is the data folder blocked with .htaccess? To stop anyone from directly downloading `data/events.json` in the browser; Apache returns 403 Forbidden while PHP can still read it from disk.
4. What did the test page print for each row? Events before: 6, Next id: 7, Saved: yes, During: 7, findEvent(7): yes, Restored: yes, After: 6.
5. What would happen to the data if two visitors saved at the same instant without a lock? One write could overwrite the other or leave the JSON file half-written and corrupted.
## Task 3: list
| Address | Events shown |
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 3 |
| category=Talk&when=past | 0 |
 
1. What does `use ($category, $when, $q, $today)` do in the filter function? It imports those outer variables into the anonymous closure function so the filter logic can read them.
2. Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work? Because ISO format (`YYYY-MM-DD`) puts the largest unit first (year, then month, then day), so alphabetical order matches chronological order.
3. Why are the flash messages looked up in an array instead of printed? To prevent XSS attacks via the URL; only whitelisted messages can ever be displayed, and anything else like `?msg=<b>hi</b>` is ignored.
4. Which array functions calculate the statistics? `count()`, `array_filter()`, `array_sum()`, `array_column()`, and `array_count_values()`.