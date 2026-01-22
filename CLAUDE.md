# CLAUDE.md - AI Assistant Development Guide

**Repository**: T-A
**Owner**: BDarling280
**Last Updated**: 2026-01-22
**Status**: Early Stage / Initial Setup

---

## Table of Contents

1. [Repository Overview](#repository-overview)
2. [Codebase Structure](#codebase-structure)
3. [Development Workflows](#development-workflows)
4. [Git Conventions](#git-conventions)
5. [Code Conventions](#code-conventions)
6. [AI Assistant Guidelines](#ai-assistant-guidelines)
7. [Common Tasks](#common-tasks)
8. [Testing Strategy](#testing-strategy)
9. [Deployment](#deployment)

---

## Repository Overview

### Current State
This is a **new repository** in the initial setup phase. The codebase is minimal and ready for development.

### Project Purpose
Based on branch naming conventions (`claude/attendance-issue-tracker-*`), this repository appears to be related to attendance tracking or issue management functionality.

### Key Information
- **Main Branch**: Not explicitly set, but follows standard `main` branch convention
- **Development Pattern**: Feature branches prefixed with `claude/`
- **Remote**: Local proxy setup for development

---

## Codebase Structure

### Current Files
```
T-A/
├── .git/              # Git repository metadata
├── README.md          # Project documentation (minimal)
└── CLAUDE.md          # This file - AI assistant guide
```

### Expected Future Structure
As the project evolves, expect the following structure:

```
T-A/
├── src/               # Source code
│   ├── components/    # Reusable components
│   ├── services/      # Business logic and API services
│   ├── utils/         # Utility functions
│   ├── models/        # Data models and types
│   └── config/        # Configuration files
├── tests/             # Test files
│   ├── unit/          # Unit tests
│   ├── integration/   # Integration tests
│   └── e2e/           # End-to-end tests
├── docs/              # Additional documentation
├── scripts/           # Build and utility scripts
├── public/            # Static assets (if web app)
├── .gitignore         # Git ignore patterns
├── package.json       # Dependencies (if Node.js)
├── README.md          # Project overview
└── CLAUDE.md          # This guide
```

---

## Development Workflows

### Branch Strategy

**Claude Development Branches**:
- All AI-assisted development happens on branches prefixed with `claude/`
- Branch naming pattern: `claude/<feature-description>-<session-id>`
- Examples:
  - `claude/attendance-issue-tracker-M3gqr`
  - `claude/claude-md-mkpnmdgr2a8hv418-ZnGxQ`

**Branch Lifecycle**:
1. Create feature branch from current state
2. Develop and commit changes on feature branch
3. Push to remote with `git push -u origin <branch-name>`
4. Create pull request when ready for review
5. Merge to main after approval

### Commit Message Conventions

Follow conventional commit format:

```
<type>(<scope>): <subject>

<body>

<footer>
```

**Types**:
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes (formatting, etc.)
- `refactor`: Code refactoring
- `test`: Test additions or changes
- `chore`: Build process or auxiliary tool changes
- `perf`: Performance improvements

**Examples**:
```
feat(attendance): add user check-in functionality

Implements basic check-in system with timestamp recording
and user validation.

Closes #123
```

```
fix(api): handle null responses from external service

Added null checks and fallback logic to prevent crashes
when the attendance API returns unexpected null values.
```

### Pull Request Guidelines

**PR Title Format**: Same as commit message format

**PR Description Should Include**:
- **Summary**: Brief description of changes
- **Motivation**: Why these changes are needed
- **Changes**: List of key modifications
- **Testing**: How changes were tested
- **Screenshots**: If UI changes are involved
- **Breaking Changes**: Any backwards-incompatible changes

---

## Git Conventions

### Critical Git Rules

1. **Always develop on Claude branches** starting with `claude/` and ending with session ID
2. **Never push to main directly** - use pull requests
3. **Always use** `git push -u origin <branch-name>` for pushing
4. **Network resilience**: If push/pull fails, retry up to 4 times with exponential backoff (2s, 4s, 8s, 16s)
5. **Never skip hooks** unless explicitly requested
6. **Never force push** to main/master branches

### Git Operations Best Practices

**Fetching**:
```bash
git fetch origin <branch-name>
```

**Pulling**:
```bash
git pull origin <branch-name>
```

**Pushing**:
```bash
git push -u origin <branch-name>
```

**Creating Branches**:
```bash
git checkout -b claude/<feature-description>-<session-id>
```

---

## Code Conventions

### General Principles

1. **Simplicity First**: Avoid over-engineering
2. **YAGNI**: You Aren't Gonna Need It - don't build for hypothetical futures
3. **DRY**: Don't Repeat Yourself - but three occurrences before abstracting
4. **Clear Naming**: Use descriptive, self-documenting names
5. **Security**: Always validate at system boundaries (user input, external APIs)

### Code Style

**Consistency**:
- Follow existing patterns in the codebase
- Match indentation style (tabs vs spaces)
- Use consistent naming conventions

**Comments**:
- Only add comments where logic isn't self-evident
- Avoid redundant comments that restate the code
- Prefer self-documenting code over comments

**Error Handling**:
- Validate at system boundaries only
- Trust internal code and framework guarantees
- Don't handle errors that can't happen

### Security Guidelines

**Always Check For**:
- Command injection vulnerabilities
- Cross-Site Scripting (XSS)
- SQL injection
- Path traversal attacks
- Authentication/authorization bypasses
- Sensitive data exposure
- OWASP Top 10 vulnerabilities

**Best Practices**:
- Validate and sanitize all user input
- Use parameterized queries for database access
- Implement proper authentication and session management
- Never commit secrets, API keys, or credentials
- Use environment variables for sensitive configuration

---

## AI Assistant Guidelines

### When Working on This Codebase

1. **Always read files before modifying** - Never propose changes to unread code
2. **Use TodoWrite tool** for planning and tracking multi-step tasks
3. **Keep changes focused** - Only make requested changes, avoid scope creep
4. **Prefer editing over creating** - Edit existing files rather than creating new ones
5. **Security first** - Fix vulnerabilities immediately if introduced

### Task Workflow

**For New Features**:
1. Read relevant existing code
2. Create todo list with TodoWrite if multi-step
3. Ask clarifying questions with AskUserQuestion if needed
4. Implement changes incrementally
5. Update todos as you progress
6. Test the implementation
7. Commit with clear message
8. Push to feature branch

**For Bug Fixes**:
1. Understand the bug by reading code and reproduction steps
2. Identify root cause
3. Implement minimal fix
4. Verify fix resolves the issue
5. Commit and push

**For Questions**:
1. Search codebase for relevant code
2. Read and analyze relevant files
3. Provide detailed, accurate answer with file references (e.g., `src/app.js:42`)

### Tool Usage Priorities

**File Operations**:
- Read files: Use `Read` tool (not `cat`)
- Search files: Use `Glob` tool (not `find`)
- Search content: Use `Grep` tool (not `grep` command)
- Edit files: Use `Edit` tool (not `sed`/`awk`)
- Create files: Use `Write` tool (not `echo >`)

**Code Exploration**:
- For broad exploration: Use `Task` tool with `subagent_type=Explore`
- For specific files: Use `Glob` or `Read` directly
- For specific code: Use `Grep` or `Read` directly

**Git Operations**:
- Always use `Bash` tool for git commands
- Follow the git conventions above
- Never use interactive git commands (`git add -i`, `git rebase -i`)

### Communication Style

1. **Be concise** - Users are reading in a terminal
2. **No emojis** unless explicitly requested
3. **Be direct** - Prioritize technical accuracy over validation
4. **Use markdown** for formatting
5. **Reference code locations** with `file:line` format

---

## Common Tasks

### Setting Up Development Environment

```bash
# Clone repository (if needed)
git clone <repository-url>
cd T-A

# Create new feature branch
git checkout -b claude/<feature-name>-<session-id>

# Install dependencies (when package.json exists)
npm install
# or
pip install -r requirements.txt
# or appropriate package manager for the tech stack
```

### Running Tests

```bash
# To be defined based on testing framework chosen
# Examples:
npm test                    # Node.js with Jest/Mocha
pytest                      # Python with pytest
cargo test                  # Rust
go test ./...              # Go
```

### Building the Project

```bash
# To be defined based on build system
# Examples:
npm run build              # Node.js
python setup.py build      # Python
cargo build --release      # Rust
go build                   # Go
```

### Code Formatting

```bash
# To be defined based on language and tools
# Examples:
npm run format             # Prettier for JS/TS
black .                    # Python
rustfmt                    # Rust
gofmt -w .                # Go
```

---

## Testing Strategy

### Test Pyramid

1. **Unit Tests** (70%): Test individual functions and components
2. **Integration Tests** (20%): Test interactions between components
3. **E2E Tests** (10%): Test complete user workflows

### Test Conventions

**File Naming**:
- Unit tests: `<filename>.test.<ext>` or `<filename>.spec.<ext>`
- Integration tests: `<filename>.integration.<ext>`
- E2E tests: `<filename>.e2e.<ext>`

**Test Structure**:
- Arrange: Set up test data and conditions
- Act: Execute the code being tested
- Assert: Verify the results

**Coverage Goals**:
- Aim for >80% code coverage
- 100% coverage for critical paths
- Focus on behavior, not implementation details

---

## Deployment

### Environment Setup

**Environments** (to be defined):
- `development`: Local development
- `staging`: Pre-production testing
- `production`: Live environment

### Configuration Management

**Best Practices**:
- Use environment variables for configuration
- Never commit secrets or API keys
- Maintain separate configs for each environment
- Document all required environment variables

**Example `.env.example`**:
```
# Database
DATABASE_URL=
DATABASE_NAME=

# API Keys
API_KEY=
API_SECRET=

# Environment
NODE_ENV=development
PORT=3000
```

### Deployment Checklist

- [ ] All tests passing
- [ ] Code reviewed and approved
- [ ] Documentation updated
- [ ] Environment variables configured
- [ ] Database migrations applied (if applicable)
- [ ] Monitoring and logging configured
- [ ] Rollback plan prepared

---

## Project Evolution Notes

### Technology Stack
**To Be Determined** - Update this section as technologies are chosen:
- Language:
- Framework:
- Database:
- Testing:
- Build Tools:
- Deployment Platform:

### Architecture Decisions

Document key architectural decisions here as the project evolves.

**Format**:
```
### [Decision Title] - [Date]
**Context**: Why this decision was needed
**Decision**: What was decided
**Consequences**: Trade-offs and implications
```

---

## Resources and References

### Documentation
- [Git Conventional Commits](https://www.conventionalcommits.org/)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Semantic Versioning](https://semver.org/)

### Internal Documentation
- README.md - Project overview and getting started
- (Additional docs to be added as project grows)

---

## Maintenance

### Updating This Document

This document should be updated when:
- Project structure changes significantly
- New conventions are established
- Technology stack is chosen or changes
- Development workflows evolve
- New team patterns emerge

### Version History

- **2026-01-22**: Initial version created
  - Established basic structure and conventions
  - Defined git workflows and branch strategy
  - Set up AI assistant guidelines

---

## Quick Reference

### Essential Commands

```bash
# Create feature branch
git checkout -b claude/<feature>-<session-id>

# Stage and commit
git add .
git commit -m "feat(scope): description"

# Push to remote
git push -u origin <branch-name>

# Create PR (using gh CLI)
gh pr create --title "feat(scope): description" --body "..."

# Check status
git status
git log --oneline -10
```

### File References Format
When referencing code, use: `path/to/file.ext:line_number`

Example: "The authentication logic is in `src/auth/login.js:45`"

---

**Note**: This is a living document. Keep it updated as the project evolves and new patterns emerge.
