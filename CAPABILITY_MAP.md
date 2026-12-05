# Capability Map: PPDB Online

| Module id | Responsibility | Depends on |
|---|---|---|
| `database-foundation` | Create `db_ppdb`, `pendaftaran`, and PDO connection | None |
| `public-pages` | Landing page, navigation, and responsive form UI | `database-foundation` |
| `client-validation` | Five required browser events, feedback, and confirmation modal | `public-pages` |
| `registration-processing` | Server validation, duplicate check, secure insert, PRG session | `database-foundation`, `client-validation` |
| `result-page` | Fetch and display successful registration from the database | `registration-processing` |
| `documentation-diagrams` | Installation guide, examination checklist, diagrams, and test notes | `public-pages`, `registration-processing`, `result-page` |

Build order: `database-foundation` -> `public-pages` -> `client-validation` -> `registration-processing` -> `result-page` -> `documentation-diagrams`
