---
paths:
  - 'app/Services/{Catalog,Production,Inventory}/**'
---

# Catalog Production Inventory

## Reports follow the product's option order
Stock and production rows sort through `ChoiceOrder` (product editor order of groups and values, not alphabetical). Bundle choices use both `component · group` (order snapshots) and bare `group` (stock rows) labels. Unknown choices go last.
