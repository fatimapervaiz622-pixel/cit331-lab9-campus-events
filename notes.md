# Lab 9 notes
 
## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array? ...
2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list? ...
3. What is the PHP equivalent of JavaScript's map, filter and reduce? ...
4. What does usort need as its second argument, and what does <=> return? ...
<<<<<<< Updated upstream
=======
<<<<<<< HEAD
5. Why is an array of records the same shape as JSON? ...
=======
>>>>>>> Stashed changes
5. Why is an array of records the same shape as JSON? ...
## Task 2: storage
1. What does LOCK_EX do and why does a web application need it? LOCK_EX acquires an exclusive lock on the file while writing, preventing two simultaneous requests from corrupting or overwriting each other's data.
2. What does loadEvents return when the file is damaged? Why not let the error show? It returns an empty array `[]` instead of crashing, so visitors never see raw server errors or file paths.
3. Why is the data folder blocked with .htaccess? To stop anyone from directly downloading `data/events.json` in the browser; Apache returns 403 Forbidden while PHP can still read it from disk.
4. What did the test page print for each row? Events before: 6, Next id: 7, Saved: yes, During: 7, findEvent(7): yes, Restored: yes, After: 6.
<<<<<<< Updated upstream
5. What would happen to the data if two visitors saved at the same instant without a lock? One write could overwrite the other or leave the JSON file half-written and corrupted.
=======
5. What would happen to the data if two visitors saved at the same instant without a lock? One write could overwrite the other or leave the JSON file half-written and corrupted.
>>>>>>> task2-storage
>>>>>>> Stashed changes
