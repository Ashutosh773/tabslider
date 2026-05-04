1. How long did you spend on the coding test? What would you add to your solution if you had more time?
 If you didn't spend much time on the coding test then use this as an opportunity to explain what you would add.
 
 Answer : 
 
 I spent around 4–5 hours on the coding test. My priority was to deliver a fully working solution with clean CRUD operations, dynamic tabs, and a synchronized slider that behaves correctly across views.

If I had more time, I would focus on making the solution more production-ready rather than just functional. On the backend, I would replace raw SQL queries with prepared statements, add proper validation, and structure the code



2. How would you track down a performance issue in production? Have you ever had to do this?

Answer

First, I try to confirm and scope the problem — is it affecting all users or specific endpoints? I check basic metrics like response time, error rates, CPU, memory, and database load using monitoring tools or server dashboards.

Next, I narrow down where the slowdown is happening:

Application layer → Add temporary logging or use profiling (like Xdebug) to identify slow code paths
Database layer → Enable slow query logs, check for missing indexes, heavy joins, or N+1 queries
API/network → Use browser DevTools or logs to see if any API calls are slow
Infrastructure → Check server load, disk I/O, or network latency

Once I identify the bottleneck, I reproduce it in a controlled environment and apply fixes like:

Optimizing queries (joins, indexes)
Reducing redundant calls
Adding caching (Redis, query cache)
Optimizing loops or heavy processing logic


3. Please describe yourself using JSON


Answer : 

{
  "name": "Ashutosh Shirole",
  "role": "Senior PHP Developer",
  "profile": {
    "summary": "A practical and solution-oriented developer with 5+ years of experience in building scalable backend systems and web applications.",
    "core_focus": ["Backend Development", "System Design", "Performance Optimization"]
  },
  "skills": {
    "backend": ["PHP", "Laravel", "CodeIgniter"],
    "database": ["MySQL", "PostgreSQL"],
    "frontend": ["JavaScript", "jQuery", "Bootstrap"],
    "cloud": ["AWS"],
    "other": ["REST APIs", "Caching", "Debugging", "Multitenant Architecture"]
  },
  "strengths": [
    "Strong problem-solving mindset",
    "Efficient debugging of production issues",
    "Writing clean and maintainable code",
    "Quick adaptability to new technologies"
  ],
  "experience": {
    "years": 5,
    "domains": [
      "Web Applications",
      "Data Visualization Dashboards",
      "Gaming Platforms",
      "E-commerce Systems"
    ]
  },
  "work_style": {
    "approach": "Deliver working solutions first, then optimize for scalability and performance",
    "team": "Collaborative and proactive",
    "learning": "Continuously improving through real-world challenges"
  },
  "achievements": [
    "Improved application performance from 6s to under 1s by optimizing queries",
    "Built scalable backend systems for dynamic applications"
  ],
  "goals": [
    "Grow into a technical lead role",
    "Master system design",
    "Build high-scale distributed systems"
  ]
}
 