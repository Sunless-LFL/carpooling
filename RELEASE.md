# Release review

Verify booking and cancellation on SQLite and concurrent requests on the target database. Use fictitious payment details.

1. Review the diff, dependency alerts and test evidence for the exact commit.
2. Document behavior changes, compatibility and rollback in the release notes.
3. After approval, tag the tested commit with a new version. Record SHA-256 checksums for distributable artifacts.
4. If verification fails, withdraw the candidate and restore the previous tested version. Never move an existing tag.
