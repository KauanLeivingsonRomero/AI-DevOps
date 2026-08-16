# AI DevOps - Project Context
- Heartbeats
- Logs
- Docker/container monitoring
- Incidents
- Alerts
- AI-powered infrastructure analysis
- AI-assisted troubleshooting
- Deployment insights


---


# Technology Stack


## Backend


- PHP
- Laravel
- PostgreSQL
- Redis
- Filament


## Infrastructure


- Docker
- Docker Compose


## Development


Development runs completely inside Docker.


Current services:


- app
- postgres
- redis
- queue
- scheduler


Application:


http://localhost:8000


Filament:


http://localhost:8000/admin


---


# Docker


Development compose:


compose.dev.yaml


The application container:


- PHP 8.4
- Composer
- Node.js
- www-data user


Services:


app:
    Laravel application


queue:
    php artisan queue:work --sleep=3 --tries=3


scheduler:
    php artisan schedule:work


postgres:
    PostgreSQL 17


redis:
    Redis 8


Network:


ai-devops


---


# Current Architecture


```text
                 Filament
                    |
                    |
                Laravel
                    |
          +---------+---------+
          |                   |
      PostgreSQL             Redis
          |
       Servers
          |
     Server Metrics

Agent architecture:

Linux Server
     |
     | HTTPS
     v
Laravel Agent API
     |
     v
PostgreSQL
     |
     v
Filament Dashboard
Authentication

There are two different authentication concepts.

Filament

Normal Laravel/Filament user authentication.

Servers currently belong to:

User -> Servers

Agent

Servers have an Agent token.

The plaintext token is generated once and never stored.

Database stores:

agent_token_hash

Token format:

adv_<random token>

Hash:

SHA-256

Agent requests use:

Authorization: Bearer adv_xxxxx

Authentication middleware:

AuthenticateAgent

Flow:

Bearer token
    |
    v
SHA-256
    |
    v
agent_token_hash
    |
    v
Server

Invalid/missing token returns HTTP 401.

Current Database
users

Laravel default users.

servers

Current conceptual fields:

id
user_id
name
hostname
ip_address
cpu_cores
agent_token_hash
status
last_seen_at
created_at
updated_at

Relationships:

User
hasMany
Server

Server
belongsTo
User

Server
hasMany
ServerMetric

Server Metrics

Table:

server_metrics

Fields:

id
server_id
cpu_percent
memory_percent
disk_percent
load_1m
recorded_at
created_at
updated_at

Relationships:

Server
hasMany
ServerMetric

ServerMetric
belongsTo
Server

Metric validation:

cpu_percent >= 0

memory_percent = 0..100

disk_percent = 0..100

load_1m >= 0

Important:

CPU can be greater than 100%.

Example:

4-core server:

150% CPU

means approximately 1.5 CPU cores being consumed.

Do NOT normalize CPU before storing it.

Store raw CPU percentage.

cpu_cores is stored separately on servers.

Example:

cpu_percent = 150
cpu_cores = 4

Normalized CPU capacity:

150 / (4 * 100) = 37.5%

Filament

Filament is the administration/dashboard UI.

Current panel:

/admin

Server Resource created:

ServerResource

Current Server CRUD supports:

name
hostname
IP address
status
CPU cores

System-managed fields should not be manually entered:

user_id
agent_token_hash
last_seen_at
Agent Token Provisioning

When creating a Server:

Create Server
     |
     v
AgentTokenService
     |
     +---- plaintext token
     |
     +---- SHA-256 hash
              |
              v
        PostgreSQL

Plaintext token is shown once.

Never store plaintext Agent tokens in the database.

Current service:

app/Services/AgentTokenService.php

Agent API
Heartbeat

Endpoint:

POST /api/agent/heartbeat

Authentication:

Bearer Agent token

Behavior:

authenticate Agent
identify Server
update last_seen_at
update status = online

Example response:

{
    "status": "ok",
    "server": {
        "id": 8,
        "name": "Production API",
        "status": "online",
        "last_seen_at": "..."
    }
}
Metrics

Endpoint:

POST /api/agent/metrics

Authentication:

Bearer Agent token

Example request:

{
    "cpu_percent": 37.5,
    "memory_percent": 64.2,
    "disk_percent": 52.1,
    "load_1m": 1.12
}

Metrics are stored in:

server_metrics

Current Progress

Completed:

[x] Docker development environment

[x] PHP container

[x] Composer

[x] Node.js

[x] PostgreSQL

[x] Redis

[x] Laravel installed

[x] Laravel application running on port 8000

[x] Queue worker

[x] Scheduler

[x] Filament installed

[x] Filament admin panel

[x] Server model

[x] Server migration

[x] Server Filament Resource

[x] User -> Server ownership

[x] Agent token generation

[x] Agent token hashing

[x] Agent authentication middleware

[x] Agent heartbeat API

[x] Server last_seen_at update

[x] Server status update

[x] ServerMetric model

[x] ServerMetric migration

[x] Server -> metrics relationship

[x] Agent metrics API

[x] CPU validation allowing values > 100%

[x] cpu_cores field

Current Working Test

Valid Agent heartbeat:

POST /api/agent/heartbeat

Authorization:

Bearer <agent-token>

Expected:

HTTP 200

status = ok

server status = online

last_seen_at updated

Valid metrics:

POST /api/agent/metrics

Authorization:

Bearer <agent-token>

Example:

{
"cpu_percent": 37.5,
"memory_percent": 64.2,
"disk_percent": 52.1,
"load_1m": 1.12
}

Next Steps
Immediate
Build the first Agent CLI application.
Agent should collect:
hostname
CPU cores
CPU usage
memory usage
disk usage
load average
Agent should send:
heartbeat
metrics
Test Agent against local Laravel API.
Future Architecture

Agent:

AI DevOps Agent
    |
    +-- Heartbeat
    +-- CPU
    +-- Memory
    +-- Disk
    +-- Load
    +-- Processes
    +-- Docker
    +-- Logs

Backend:

Laravel
    |
    +-- Agent API
    +-- Authentication
    +-- Metrics
    +-- Incidents
    +-- Alerts
    +-- AI Analysis

Dashboard:

Filament
    |
    +-- Dashboard
    +-- Servers
    +-- Metrics
    +-- Incidents
    +-- Alerts
    +-- AI Analysis
Important Architectural Principles
Agent tokens are never stored in plaintext.
Agent authentication is separate from user authentication.
Server ownership must always be enforced server-side.
Metrics are time-series data and should not be stored directly on servers.
CPU percentage may exceed 100%.
Store raw CPU percentage and CPU core count separately.
Filament is the UI layer, not the business logic layer.
Business logic should eventually move into Services.
Agent API must remain independent from Filament.
AI analysis should consume reliable monitoring data rather than directly controlling infrastructure initially.
Last Known State

The following has been successfully tested:

Filament Server creation
Agent token generation
Agent authentication
Heartbeat
Metrics submission
Metrics persistence

Last successful metric example:

server_id: 8

cpu_percent: 37.50

memory_percent: 64.20

disk_percent: 52.10

load_1m: 1.12
