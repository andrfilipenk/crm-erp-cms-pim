# Custom PHP Framework & Unified Business System Design

## 1. Overview

### 1.1 Project Vision
A unified business management platform combining CRM, ERP, CMS, and PIM capabilities, built on a proprietary PHP framework designed for extreme performance, security, and extensibility. The system eliminates code duplication and complexity found in existing solutions through a well-architected modular design.

### 1.2 Core Objectives
- **Zero External Dependencies**: All framework components built in-house
- **Modular Architecture**: Easy feature addition without code duplication
- **Performance First**: Optimized for speed and scalability
- **Security by Design**: Built-in protection mechanisms at framework level
- **Developer Experience**: Intuitive API for rapid module development

### 1.3 Technology Stack
| Layer | Technology |
|-------|-----------|
| Backend Language | PHP 8.1+ |
| Database | MySQL 8.0+ |
| Frontend Framework | Bootstrap 5 |
| Client Scripting | Vanilla JavaScript + Ajax |
| Architecture Pattern | MVC with Service Layer |

## 2. System Architecture

### 2.1 High-Level Architecture

```mermaid
graph TB
    subgraph "Presentation Layer"
        UI[Web Interface - Bootstrap 5]
        API[RESTful API Endpoints]
    end
    
    subgraph "Application Layer"
        Router[Request Router]
        Controller[Controllers]
        Middleware[Middleware Pipeline]
        View[View Renderer]
    end
    
    subgraph "Business Logic Layer"
        CRM[CRM Services]
        ERP[ERP Services]
        CMS[CMS Services]
        PIM[PIM Services]
        Core[Core Services]
    end
    
    subgraph "Data Access Layer"
        ORM[Custom ORM]
        QueryBuilder[Query Builder]
        Migration[Migration System]
        Cache[Cache Manager]
    end
    
    subgraph "Infrastructure Layer"
        Auth[Authentication]
        Security[Security Manager]
        Logger[Logging System]
        Event[Event Dispatcher]
        Validator[Validation Engine]
    end
    
    subgraph "Data Storage"
        DB[(MySQL Database)]
        FileStore[File Storage]
        Session[Session Store]
    end
    
    UI --> Router
    API --> Router
    Router --> Middleware
    Middleware --> Controller
    Controller --> CRM
    Controller --> ERP
    Controller --> CMS
    Controller --> PIM
    Controller --> View
    
    CRM --> Core
    ERP --> Core
    CMS --> Core
    PIM --> Core
    
    Core --> ORM
    Core --> Auth
    Core --> Security
    Core --> Event
    Core --> Validator
    
    ORM --> QueryBuilder
    QueryBuilder --> DB
    ORM --> Cache
    Auth --> Session
    CMS --> FileStore
    PIM --> FileStore
    
    Logger -.-> DB
```

### 2.2 Directory Structure Strategy

The framework employs a clear separation of concerns through organized directories:

| Directory | Purpose | Access Level |
|-----------|---------|--------------|
| `/core` | Framework foundation (Router, ORM, Security) | System Only |
| `/app` | Application-specific code (Controllers, Models) | Developer |
| `/modules` | Business modules (CRM, ERP, CMS, PIM) | Pluggable |
| `/config` | Configuration files (Database, App settings) | Protected |
| `/public` | Web-accessible assets (CSS, JS, Images) | Public |
| `/storage` | Runtime data (Logs, Cache, Uploads) | Protected |
| `/database` | Migrations and seeds | Developer |
| `/views` | Template files | Developer |
| `/tests` | Unit and integration tests | Developer |
| `/docs` | HTML documentation for framework | Public/Developer |

### 2.3 Request Lifecycle

```mermaid
sequenceDiagram
    participant Client
    participant Router
    participant Middleware
    participant Controller
    participant Service
    participant Model
    participant Database
    
    Client->>Router: HTTP Request
    Router->>Router: Parse URL & Method
    Router->>Middleware: Execute Pipeline
    
    Middleware->>Middleware: Authentication
    Middleware->>Middleware: Authorization
    Middleware->>Middleware: Input Sanitization
    Middleware->>Middleware: CSRF Validation
    
    Middleware->>Controller: Forward Request
    Controller->>Controller: Validate Input
    Controller->>Service: Business Logic Call
    Service->>Model: Data Operation
    Model->>Database: Query Execution
    Database-->>Model: Result Set
    Model-->>Service: Processed Data
    Service-->>Controller: Business Result
    Controller->>Controller: Prepare Response
    Controller-->>Client: HTTP Response (View/JSON)
```

## 3. Core Framework Components

### 3.1 Request Router

**Responsibility**: Map HTTP requests to appropriate controllers and actions.

**Key Features**:
- RESTful routing conventions
- Named routes with parameter binding
- Route grouping with prefix and middleware
- Dynamic route generation
- HTTP method validation

**Route Definition Approach**:
Routes are registered through a fluent interface with support for constraints and defaults.

### 3.2 Custom ORM (Object-Relational Mapping)

**Design Philosophy**: Active Record pattern with Query Builder support for complex queries.

**Core Capabilities**:

| Feature | Description |
|---------|-------------|
| Model Definition | Class-based entity representation |
| Relationships | One-to-One, One-to-Many, Many-to-Many, Polymorphic |
| Lazy Loading | Deferred relationship loading |
| Eager Loading | Pre-load relationships to avoid N+1 queries |
| Query Scopes | Reusable query constraints |
| Soft Deletes | Mark records as deleted without physical removal |
| Timestamps | Automatic created_at and updated_at management |
| Events | Model lifecycle hooks (creating, created, updating, etc.) |

**Query Builder Features**:
- Fluent interface for SQL construction
- Parameter binding for SQL injection prevention
- Aggregate functions (count, sum, avg, min, max)
- Join operations (inner, left, right, cross)
- Subquery support
- Transaction management

### 3.3 Security Manager

**Multi-Layer Protection Strategy**:

```mermaid
graph LR
    Request[Incoming Request] --> InputSan[Input Sanitization]
    InputSan --> CSRF[CSRF Token Validation]
    CSRF --> XSS[XSS Protection]
    XSS --> SQLInj[SQL Injection Prevention]
    SQLInj --> AuthZ[Authorization Check]
    AuthZ --> RateLimit[Rate Limiting]
    RateLimit --> Controller[Controller Action]
```

**Security Components**:

| Component | Protection Against |
|-----------|-------------------|
| Input Sanitizer | Malicious input, script injection |
| CSRF Guard | Cross-site request forgery |
| XSS Filter | Cross-site scripting attacks |
| SQL Injection Shield | Database injection attacks (via prepared statements) |
| Password Hasher | Weak password storage (Argon2id) |
| Session Manager | Session hijacking and fixation |
| Rate Limiter | Brute force and DDoS attacks |
| Content Security Policy | Unauthorized resource loading |

### 3.4 Authentication & Authorization

**Authentication System**:
- Session-based authentication with secure cookie handling
- Multi-factor authentication support
- Password reset with time-limited tokens
- Remember me functionality with device tracking
- Account lockout after failed attempts

**Authorization System**:
- Role-Based Access Control (RBAC)
- Permission-based granular control
- Resource ownership verification
- Middleware-based route protection
- Dynamic permission checking in views

**User Role Hierarchy**:

```mermaid
graph TD
    SuperAdmin[Super Administrator] --> Admin[Administrator]
    Admin --> Manager[Manager]
    Manager --> User[Standard User]
    User --> Guest[Guest]
    
    SuperAdmin -.System Configuration.-> SysConfig[All Permissions]
    Admin -.Module Management.-> ModMgmt[Module-level Permissions]
    Manager -.Team Operations.-> TeamOps[Department Permissions]
    User -.Personal Tasks.-> UserOps[Limited Permissions]
    Guest -.View Only.-> ReadOnly[Read Permissions]
```

### 3.5 Validation Engine

**Validation Rules Strategy**:
Declarative validation with reusable rule sets and custom validators.

**Built-in Validation Rules**:
- Required, Optional, Nullable
- String (min, max, regex, alpha, alphanumeric, email, url)
- Numeric (integer, decimal, min, max, between)
- Date (date format, before, after, between)
- File (mime type, size, dimensions for images)
- Database (unique, exists, custom queries)
- Custom (user-defined validation logic)

### 3.6 Event System

**Purpose**: Decouple application components through event-driven architecture.

**Event Flow**:

```mermaid
sequenceDiagram
    participant Trigger as Event Trigger
    participant Dispatcher as Event Dispatcher
    participant Listener1 as Listener 1
    participant Listener2 as Listener 2
    participant Queue as Queue System
    
    Trigger->>Dispatcher: Fire Event
    Dispatcher->>Listener1: Synchronous Execution
    Listener1-->>Dispatcher: Complete
    Dispatcher->>Listener2: Synchronous Execution
    Listener2-->>Dispatcher: Complete
    Dispatcher->>Queue: Queue Async Listeners
    Dispatcher-->>Trigger: Event Handled
    Queue->>Queue: Process Background Tasks
```

**Use Cases**:
- User registration triggers welcome email
- Order placement triggers inventory update
- File upload triggers image processing
- Audit logging for sensitive operations

### 3.7 Caching System

**Multi-Level Caching Strategy**:

| Cache Level | Storage | Purpose | TTL |
|-------------|---------|---------|-----|
| Query Cache | File/Memory | Database query results | Configurable |
| View Cache | File | Rendered template output | Until invalidation |
| Application Cache | File/Memory | Application state, config | Long-lived |
| Session Cache | File/Database | User session data | Session duration |
| HTTP Cache | Browser | Static assets | Long-lived |

**Cache Invalidation Strategies**:
- Time-based expiration
- Event-based invalidation
- Manual cache clearing
- Tag-based grouped invalidation

### 3.8 Migration System

**Purpose**: Version control for database schema with rollback capability.

**Migration Workflow**:

```mermaid
stateDiagram-v2
    [*] --> Create: Generate Migration
    Create --> Pending: Migration File Created
    Pending --> Running: Execute Migration
    Running --> Applied: Success
    Running --> Failed: Error
    Failed --> Pending: Fix & Retry
    Applied --> RollingBack: Rollback Command
    RollingBack --> Pending: Reverted
    Applied --> [*]: Complete
```

**Capabilities**:
- Table creation and modification
- Index management
- Foreign key constraints
- Data seeding
- Batch migration execution
- Migration status tracking

## 4. Business Module Architecture

### 4.1 Module System Design

**Module Structure Principle**: Each business module is self-contained with its own MVC components while leveraging core framework services.

**Standard Module Anatomy**:

| Component | Location | Purpose |
|-----------|----------|---------|
| Controllers | `/modules/{module}/Controllers` | Handle HTTP requests |
| Models | `/modules/{module}/Models` | Data entities |
| Views | `/modules/{module}/Views` | UI templates |
| Services | `/modules/{module}/Services` | Business logic |
| Routes | `/modules/{module}/routes.php` | Module-specific routes |
| Migrations | `/modules/{module}/Database/Migrations` | Schema definitions |
| Config | `/modules/{module}/config.php` | Module configuration |

### 4.2 CRM Module (Customer Relationship Management)

**Core Capabilities**:
- Lead tracking and conversion pipeline
- Contact and account management
- Sales opportunity management
- Activity timeline and task management
- Email integration and tracking
- Sales reporting and analytics
- Customer segmentation

**Data Model Structure**:

```mermaid
erDiagram
    CONTACT {
        int id PK
        string first_name
        string last_name
        string email
        string phone
        int account_id FK
        datetime created_at
    }
    
    ACCOUNT {
        int id PK
        string company_name
        string industry
        string website
        int owner_id FK
        datetime created_at
    }
    
    LEAD {
        int id PK
        string name
        string email
        string source
        string status
        int assigned_to FK
        datetime created_at
    }
    
    OPPORTUNITY {
        int id PK
        string title
        decimal amount
        string stage
        date close_date
        int account_id FK
        int contact_id FK
        datetime created_at
    }
    
    ACTIVITY {
        int id PK
        string type
        string subject
        text description
        datetime due_date
        int related_to_id
        string related_to_type
        int user_id FK
    }
    
    USER {
        int id PK
        string name
        string email
        int role_id FK
    }
    
    ACCOUNT ||--o{ CONTACT : "has many"
    ACCOUNT ||--o{ OPPORTUNITY : "has many"
    CONTACT ||--o{ OPPORTUNITY : "has many"
    LEAD }o--|| USER : "assigned to"
    OPPORTUNITY }o--|| USER : "owned by"
    ACTIVITY }o--|| USER : "assigned to"
    ACTIVITY }o--o| CONTACT : "related to"
    ACTIVITY }o--o| ACCOUNT : "related to"
```

**CRM Workflow - Lead to Customer**:

```mermaid
stateDiagram-v2
    [*] --> NewLead: Lead Capture
    NewLead --> Qualified: Qualification
    NewLead --> Disqualified: Not Fit
    Qualified --> Opportunity: Convert
    Opportunity --> Proposal: Send Proposal
    Proposal --> Negotiation: Discuss Terms
    Negotiation --> Won: Close Deal
    Negotiation --> Lost: Deal Failed
    Won --> Customer: Create Account
    Customer --> [*]
    Lost --> [*]
    Disqualified --> [*]
```

### 4.3 ERP Module (Enterprise Resource Planning)

**Core Capabilities**:
- Inventory management and tracking
- Purchase order management
- Sales order processing
- Warehouse management
- Financial accounting
- Human resource management
- Production planning

**ERP Submodules**:

| Submodule | Responsibility |
|-----------|----------------|
| Inventory | Stock levels, reorder points, SKU management |
| Procurement | Vendor management, purchase orders, receiving |
| Sales | Quotations, sales orders, invoicing |
| Warehouse | Locations, transfers, stock movements |
| Finance | General ledger, accounts payable/receivable, reporting |
| HR | Employee records, payroll, attendance, leave management |
| Manufacturing | Bill of materials, work orders, production scheduling |

**Inventory & Order Flow**:

```mermaid
sequenceDiagram
    participant Customer
    participant Sales
    participant Inventory
    participant Warehouse
    participant Procurement
    participant Vendor
    
    Customer->>Sales: Place Order
    Sales->>Inventory: Check Stock
    
    alt Stock Available
        Inventory-->>Sales: Confirm Availability
        Sales->>Warehouse: Create Pick List
        Warehouse->>Warehouse: Pick Items
        Warehouse->>Customer: Ship Order
    else Stock Insufficient
        Inventory-->>Procurement: Trigger Purchase Order
        Procurement->>Vendor: Send PO
        Vendor-->>Warehouse: Deliver Goods
        Warehouse->>Inventory: Update Stock
        Inventory->>Warehouse: Create Pick List
        Warehouse->>Customer: Ship Order
    end
```

**Financial Data Model**:

```mermaid
erDiagram
    ACCOUNT_CHART {
        int id PK
        string account_code
        string account_name
        string account_type
        int parent_id FK
    }
    
    JOURNAL_ENTRY {
        int id PK
        string entry_number
        date entry_date
        text description
        int created_by FK
    }
    
    JOURNAL_LINE {
        int id PK
        int journal_entry_id FK
        int account_id FK
        decimal debit
        decimal credit
        text memo
    }
    
    INVOICE {
        int id PK
        string invoice_number
        date invoice_date
        date due_date
        decimal total_amount
        string status
        int customer_id FK
    }
    
    PAYMENT {
        int id PK
        string payment_number
        date payment_date
        decimal amount
        string method
        int invoice_id FK
    }
    
    JOURNAL_ENTRY ||--o{ JOURNAL_LINE : contains
    JOURNAL_LINE }o--|| ACCOUNT_CHART : posts_to
    INVOICE ||--o{ PAYMENT : receives
```

### 4.4 CMS Module (Content Management System)

**Core Capabilities**:
- Page builder with drag-and-drop interface
- Content versioning and revision history
- Multi-language content support
- SEO optimization tools
- Media library management
- Menu and navigation builder
- Widget and block system
- Template and theme management

**Content Architecture**:

```mermaid
erDiagram
    PAGE {
        int id PK
        string title
        string slug
        text content
        string template
        string status
        int parent_id FK
        int author_id FK
        datetime published_at
    }
    
    POST {
        int id PK
        string title
        string slug
        text content
        text excerpt
        int category_id FK
        int author_id FK
        string status
        datetime published_at
    }
    
    CATEGORY {
        int id PK
        string name
        string slug
        int parent_id FK
    }
    
    TAG {
        int id PK
        string name
        string slug
    }
    
    MEDIA {
        int id PK
        string filename
        string file_path
        string mime_type
        int file_size
        int uploaded_by FK
        datetime uploaded_at
    }
    
    MENU {
        int id PK
        string name
        string location
    }
    
    MENU_ITEM {
        int id PK
        int menu_id FK
        string title
        string url
        int parent_id FK
        int order
    }
    
    REVISION {
        int id PK
        string revisionable_type
        int revisionable_id
        text content
        int user_id FK
        datetime created_at
    }
    
    PAGE }o--|| USER : "authored by"
    POST }o--|| USER : "authored by"
    POST }o--|| CATEGORY : "belongs to"
    POST }o--o{ TAG : "tagged with"
    MENU ||--o{ MENU_ITEM : contains
    PAGE ||--o{ REVISION : "has versions"
    POST ||--o{ REVISION : "has versions"
```

**Content Publishing Workflow**:

```mermaid
stateDiagram-v2
    [*] --> Draft: Create Content
    Draft --> Review: Submit for Review
    Draft --> Draft: Save Changes
    Review --> Approved: Approve
    Review --> Rejected: Request Changes
    Rejected --> Draft: Revise
    Approved --> Scheduled: Schedule Publish
    Approved --> Published: Publish Now
    Scheduled --> Published: Publish Date Reached
    Published --> Archived: Archive
    Published --> Draft: Unpublish
    Archived --> [*]
```

### 4.5 PIM Module (Product Information Management)

**Core Capabilities**:
- Product catalog management
- Product attribute and variant management
- Multi-channel product distribution
- Product categorization and taxonomy
- Digital asset management
- Product enrichment workflows
- Pricing and cost management
- Product lifecycle management

**Product Data Model**:

```mermaid
erDiagram
    PRODUCT {
        int id PK
        string sku
        string name
        text description
        string status
        int brand_id FK
        datetime created_at
    }
    
    PRODUCT_VARIANT {
        int id PK
        int product_id FK
        string sku
        decimal price
        int stock_quantity
    }
    
    ATTRIBUTE {
        int id PK
        string name
        string type
        string input_type
        boolean required
    }
    
    ATTRIBUTE_VALUE {
        int id PK
        int product_id FK
        int attribute_id FK
        text value
    }
    
    VARIANT_ATTRIBUTE {
        int id PK
        int variant_id FK
        int attribute_id FK
        string value
    }
    
    CATEGORY_PIM {
        int id PK
        string name
        string slug
        int parent_id FK
        int order
    }
    
    PRODUCT_CATEGORY {
        int product_id FK
        int category_id FK
    }
    
    BRAND {
        int id PK
        string name
        string logo
    }
    
    PRODUCT_MEDIA {
        int product_id FK
        int media_id FK
        int order
        string type
    }
    
    PRICE_LIST {
        int id PK
        string name
        string currency
        date valid_from
        date valid_to
    }
    
    PRICE_LIST_ITEM {
        int id PK
        int price_list_id FK
        int product_id FK
        decimal price
    }
    
    PRODUCT ||--o{ PRODUCT_VARIANT : "has variants"
    PRODUCT ||--o{ ATTRIBUTE_VALUE : "has attributes"
    PRODUCT_VARIANT ||--o{ VARIANT_ATTRIBUTE : "has attributes"
    PRODUCT }o--o{ CATEGORY_PIM : "belongs to"
    PRODUCT }o--|| BRAND : "belongs to"
    PRODUCT ||--o{ PRODUCT_MEDIA : "has media"
    PRICE_LIST ||--o{ PRICE_LIST_ITEM : contains
    PRICE_LIST_ITEM }o--|| PRODUCT : "prices"
```

**Product Enrichment Workflow**:

```mermaid
sequenceDiagram
    participant Creator
    participant System
    participant Enricher
    participant QA
    participant Publisher
    
    Creator->>System: Create Base Product
    System->>System: Set Status: Draft
    Creator->>Enricher: Assign for Enrichment
    Enricher->>System: Add Attributes
    Enricher->>System: Upload Media
    Enricher->>System: Write Descriptions
    Enricher->>QA: Submit for Review
    QA->>System: Validate Completeness
    
    alt Complete & Accurate
        QA->>System: Approve Product
        System->>Publisher: Ready for Publishing
        Publisher->>System: Publish to Channels
        System->>System: Set Status: Published
    else Issues Found
        QA->>Enricher: Return with Feedback
        Enricher->>System: Make Corrections
        Enricher->>QA: Resubmit
    end
```

## 5. Frontend Architecture

### 5.1 UI Component Strategy

**Component Philosophy**: Reusable, responsive, and accessible components built with Bootstrap 5 foundation and enhanced with custom JavaScript.

**Component Categories**:

| Category | Components |
|----------|------------|
| Layout | Grid System, Containers, Responsive Utilities |
| Navigation | Navbar, Sidebar, Breadcrumbs, Pagination |
| Forms | Input Groups, Validation, Multi-step Forms, File Upload |
| Data Display | Tables with sorting/filtering, Cards, Lists, Timeline |
| Feedback | Modals, Toasts, Alerts, Progress Indicators |
| Interactive | Tabs, Accordions, Dropdowns, Tooltips |

### 5.2 AJAX Communication Pattern

**API Communication Flow**:

```mermaid
sequenceDiagram
    participant UI as User Interface
    participant JS as JavaScript Handler
    participant API as Backend API
    participant Valid as Validator
    participant Ctrl as Controller
    participant DB as Database
    
    UI->>JS: User Action (Click/Submit)
    JS->>JS: Prepare Request Data
    JS->>JS: Show Loading State
    JS->>API: AJAX Request (JSON)
    API->>Valid: Validate Input
    
    alt Validation Passes
        Valid->>Ctrl: Forward to Controller
        Ctrl->>DB: Execute Operation
        DB-->>Ctrl: Return Data
        Ctrl-->>API: JSON Response (Success)
        API-->>JS: Response Data
        JS->>UI: Update UI (Success)
        JS->>UI: Show Success Message
    else Validation Fails
        Valid-->>API: Validation Errors
        API-->>JS: Error Response (422)
        JS->>UI: Display Field Errors
    else Server Error
        Ctrl-->>API: Error Response (500)
        API-->>JS: Error Details
        JS->>UI: Show Error Message
    end
    
    JS->>JS: Hide Loading State
```

**Standard JSON Response Format**:

| Field | Type | Purpose |
|-------|------|---------|
| success | boolean | Operation status indicator |
| message | string | Human-readable status message |
| data | object/array | Response payload |
| errors | object | Validation errors (field-specific) |
| meta | object | Pagination, timestamps, etc. |

### 5.3 View Rendering System

**Template Engine Features**:
- Variable interpolation with automatic escaping
- Control structures (if/else, loops, switch)
- Template inheritance (layouts and sections)
- Component includes and partials
- Custom helper functions
- Asset management and versioning

**Layout Hierarchy**:

```mermaid
graph TD
    MasterLayout[Master Layout]
    MasterLayout --> Header[Header Component]
    MasterLayout --> Sidebar[Sidebar Component]
    MasterLayout --> ContentArea[Content Area]
    MasterLayout --> Footer[Footer Component]
    
    ContentArea --> ModuleLayout[Module Layout]
    ModuleLayout --> PageView[Page-Specific View]
    
    PageView --> FormPartial[Form Partial]
    PageView --> TablePartial[Table Partial]
    PageView --> ModalPartial[Modal Partial]
```

### 5.4 State Management

**Client-Side State Strategy**:
- Session storage for temporary UI state
- Local storage for user preferences
- JavaScript objects for in-memory state during page lifetime
- DOM data attributes for component-specific state

**State Synchronization**:
Real-time updates through periodic polling or WebSocket connections for critical data (notifications, inventory levels, order status).

## 6. Data Access Layer Design

### 6.1 Database Connection Management

**Connection Strategy**:
- Singleton pattern for connection pooling
- Lazy connection initialization
- Automatic reconnection on failure
- Multi-database support with named connections
- Read/write splitting for scaling

### 6.2 Query Builder Architecture

**Builder Pattern Implementation**:
Fluent interface allowing method chaining for SQL construction with automatic parameter binding.

**Supported Operations**:

| Operation | Methods |
|-----------|---------|
| Selection | select, distinct, selectRaw |
| Filtering | where, orWhere, whereIn, whereBetween, whereNull |
| Joining | join, leftJoin, rightJoin, crossJoin |
| Grouping | groupBy, having |
| Ordering | orderBy, latest, oldest |
| Limiting | limit, offset, take, skip |
| Aggregation | count, sum, avg, min, max |
| Execution | get, first, find, exists |

### 6.3 Relationship Management

**Relationship Types & Loading Strategies**:

```mermaid
graph TB
    subgraph "One-to-One"
        User1[User] -.has one.-> Profile[Profile]
    end
    
    subgraph "One-to-Many"
        Account[Account] -.has many.-> Contact[Contacts]
    end
    
    subgraph "Many-to-Many"
        Product[Product] -.belongs to many.-> Category[Categories]
        Category -.through.-> PivotTable[product_category]
    end
    
    subgraph "Polymorphic"
        Comment[Comment] -.morphs to.-> Post[Post]
        Comment -.morphs to.-> Video[Video]
    end
    
    subgraph "Loading Strategies"
        LazyLoad[Lazy Loading: Load when accessed]
        EagerLoad[Eager Loading: Pre-load with query]
    end
```

### 6.4 Transaction Management

**Transaction Isolation Approach**:
Database transactions with automatic rollback on exceptions and commit on success.

**Transaction Workflow**:

```mermaid
stateDiagram-v2
    [*] --> Begin: Start Transaction
    Begin --> Execute: Run Operations
    Execute --> Check: Check Status
    Check --> Commit: All Succeed
    Check --> Rollback: Any Fails
    Commit --> [*]: Changes Persisted
    Rollback --> [*]: Changes Reverted
```

## 7. Middleware System

### 7.1 Middleware Pipeline Concept

**Execution Flow**: Request passes through ordered middleware stack before reaching controller, response passes back through middleware in reverse.

**Middleware Chain**:

```mermaid
graph LR
    Request --> M1[CORS Handler]
    M1 --> M2[Session Start]
    M2 --> M3[CSRF Verification]
    M3 --> M4[Authentication]
    M4 --> M5[Authorization]
    M5 --> M6[Input Sanitization]
    M6 --> M7[Rate Limiting]
    M7 --> Controller[Controller Action]
    Controller --> M7R[Rate Limit Response]
    M7R --> M6R[Sanitize Output]
    M6R --> M5R[Auth Headers]
    M5R --> M4R[Session Update]
    M4R --> M3R[CSRF Token]
    M3R --> M2R[Session Close]
    M2R --> M1R[CORS Headers]
    M1R --> Response
```

### 7.2 Core Middleware Components

| Middleware | Purpose | Execution Phase |
|------------|---------|----------------|
| CORS | Handle cross-origin requests | Before & After |
| Session | Initialize user session | Before |
| CSRF | Validate anti-forgery token | Before (POST/PUT/DELETE) |
| Authentication | Verify user identity | Before |
| Authorization | Check permissions | Before |
| Input Sanitization | Clean request data | Before |
| Rate Limiting | Throttle requests | Before |
| Logging | Record request/response | After |
| Response Formatting | Structure output | After |

## 8. Module Interaction Patterns

### 8.1 Inter-Module Communication

**Communication Principles**:
- Modules communicate through well-defined service interfaces
- No direct database access across modules
- Event-driven communication for loosely coupled operations
- Shared data through unified models with access control

**Cross-Module Integration Example - Order to Inventory**:

```mermaid
sequenceDiagram
    participant ERP_Sales as ERP: Sales Service
    participant Event as Event Dispatcher
    participant ERP_Inv as ERP: Inventory Service
    participant CRM as CRM Service
    participant Notification as Notification Service
    
    ERP_Sales->>ERP_Sales: Create Sales Order
    ERP_Sales->>Event: Fire OrderCreated Event
    Event->>ERP_Inv: Listen: Update Stock
    ERP_Inv->>ERP_Inv: Reduce Inventory
    Event->>CRM: Listen: Update Opportunity
    CRM->>CRM: Mark as Won
    Event->>Notification: Listen: Send Confirmation
    Notification->>Notification: Email Customer
```

### 8.2 Shared Services Architecture

**Common Services Available to All Modules**:

| Service | Capability |
|---------|-----------|
| UserService | User management, authentication, profile |
| FileService | Upload, storage, retrieval, processing |
| EmailService | Template-based email sending |
| NotificationService | In-app notifications, alerts |
| ReportService | Report generation, export |
| AuditService | Activity logging, change tracking |
| SearchService | Full-text search across entities |
| ExportService | Data export (CSV, Excel, PDF) |
| ImportService | Data import with validation |

## 9. API Design

### 9.1 RESTful API Conventions

**Endpoint Structure Pattern**:
```
/api/v1/{module}/{resource}/{id?}/{action?}
```

**HTTP Method Semantics**:

| Method | Purpose | Request Body | Response |
|--------|---------|--------------|----------|
| GET | Retrieve resource(s) | None | Resource data |
| POST | Create new resource | Resource data | Created resource + location |
| PUT | Full update | Complete resource | Updated resource |
| PATCH | Partial update | Changed fields | Updated resource |
| DELETE | Remove resource | None | Success confirmation |

### 9.2 API Response Standards

**Success Response Structure**:
```
{
  "success": true,
  "message": "Resource retrieved successfully",
  "data": {
    // Resource or collection
  },
  "meta": {
    "pagination": {
      "total": 100,
      "per_page": 20,
      "current_page": 1,
      "last_page": 5
    },
    "timestamp": "2024-01-15T10:30:00Z"
  }
}
```

**Error Response Structure**:
```
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required"],
    "phone": ["The phone format is invalid"]
  },
  "error_code": "VALIDATION_ERROR",
  "timestamp": "2024-01-15T10:30:00Z"
}
```

**HTTP Status Code Usage**:

| Code | Meaning | Use Case |
|------|---------|----------|
| 200 | OK | Successful GET, PUT, PATCH |
| 201 | Created | Successful POST |
| 204 | No Content | Successful DELETE |
| 400 | Bad Request | Malformed request |
| 401 | Unauthorized | Authentication required |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable Entity | Validation errors |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Internal Server Error | Server error |

### 9.3 API Versioning Strategy

**Approach**: URL-based versioning for clarity and backward compatibility.

**Version Lifecycle**:
- v1: Initial release
- v2: Breaking changes introduced, v1 maintained
- v1 deprecated after 6 months
- v1 sunset after 12 months

## 10. Testing Strategy

### 10.1 Testing Pyramid

```mermaid
graph TB
    subgraph "Testing Levels"
        E2E[End-to-End Tests - 10%]
        Integration[Integration Tests - 30%]
        Unit[Unit Tests - 60%]
    end
    
    E2E --> Integration
    Integration --> Unit
    
    style Unit fill:#90EE90
    style Integration fill:#FFD700
    style E2E fill:#FF6347
```

### 10.2 Unit Testing Approach

**Scope**: Individual classes, methods, and functions in isolation.

**Test Coverage Targets**:

| Component | Coverage Target |
|-----------|----------------|
| Core Framework | 90%+ |
| Business Services | 80%+ |
| Controllers | 70%+ |
| Models | 85%+ |
| Utilities | 90%+ |

**Testing Patterns**:
- Arrange-Act-Assert (AAA) structure
- Test doubles (mocks, stubs, fakes) for dependencies
- Data providers for parametrized tests
- Database transactions with rollback for data isolation

### 10.3 Integration Testing

**Scope**: Test module interactions, database operations, and API endpoints.

**Test Scenarios**:
- API endpoint request/response validation
- Database query correctness
- Authentication and authorization flows
- Event listener execution
- File upload and processing
- Email sending

### 10.4 Test Data Management

**Strategy**:
- Factory pattern for test object creation
- Seeders for consistent test database state
- Fixtures for file-based test data
- Database refresh between test suites
- Isolated test databases

## 11. Configuration Management

### 11.1 Configuration Structure

**Environment-Based Configuration**:

| Environment | Purpose | Configuration Source |
|-------------|---------|---------------------|
| Development | Local development | .env.development |
| Testing | Automated testing | .env.testing |
| Staging | Pre-production validation | .env.staging |
| Production | Live system | .env.production |

### 11.2 Configuration Categories

**Application Configuration**:
- Application name, URL, timezone
- Debug mode, error reporting level
- Default locale and supported languages
- Session configuration

**Database Configuration**:
- Connection credentials
- Database name, host, port
- Character set and collation
- Connection pooling settings

**Security Configuration**:
- Encryption keys
- Password hashing algorithm
- Session lifetime
- CSRF token expiration
- Rate limiting thresholds

**Module Configuration**:
- Module-specific settings
- Feature flags
- Integration API keys
- Module enablement status

### 11.3 Configuration Access Pattern

**Centralized Configuration Manager**:
- Load configuration on application bootstrap
- Cache parsed configuration
- Provide dot-notation access to nested values
- Environment variable override support

## 12. Logging & Monitoring

### 12.1 Logging Strategy

**Log Levels & Usage**:

| Level | Purpose | Example Use Case |
|-------|---------|------------------|
| DEBUG | Detailed diagnostic info | Variable values, execution flow |
| INFO | General informational | User login, order created |
| WARNING | Potentially harmful situations | Deprecated API usage, slow query |
| ERROR | Error events | Exception caught, operation failed |
| CRITICAL | Critical conditions | Database unavailable, disk full |

### 12.2 Logging Architecture

```mermaid
graph LR
    App[Application] --> Logger[Logger]
    Logger --> Handler1[File Handler]
    Logger --> Handler2[Database Handler]
    Logger --> Handler3[Email Handler]
    
    Handler1 --> Daily[Daily Rotating Files]
    Handler2 --> LogTable[Log Table]
    Handler3 --> Admin[Administrator Email]
    
    Handler1 -.DEBUG/INFO/WARNING.-> Daily
    Handler2 -.ERROR/CRITICAL.-> LogTable
    Handler3 -.CRITICAL.-> Admin
```

### 12.3 Audit Trail

**Audit Logging Scope**:
- User authentication events
- Data modification operations (create, update, delete)
- Permission changes
- Configuration changes
- Financial transactions
- Sensitive data access

**Audit Record Structure**:

| Field | Description |
|-------|-------------|
| Timestamp | When the action occurred |
| User | Who performed the action |
| Action | What was done (created, updated, deleted, accessed) |
| Entity Type | What type of resource |
| Entity ID | Specific resource identifier |
| Old Values | Previous state (for updates) |
| New Values | New state |
| IP Address | Request origin |
| User Agent | Client information |

## 13. Performance Optimization

### 13.1 Database Optimization

**Strategies**:
- Proper indexing on frequently queried columns
- Query optimization through EXPLAIN analysis
- Eager loading to prevent N+1 queries
- Database query caching
- Connection pooling
- Read replica support for scaling

### 13.2 Application-Level Caching

**Caching Opportunities**:

| Cache Target | Strategy | Invalidation |
|--------------|----------|--------------|
| Configuration | Load once, cache permanently | Application restart |
| Database Queries | Cache by query hash | Time-based or event-based |
| API Responses | Cache by endpoint + parameters | Time-based |
| Computed Values | Cache expensive calculations | Event-based |
| View Fragments | Cache rendered components | Content change |

### 13.3 Asset Optimization

**Frontend Performance**:
- CSS/JavaScript minification
- Asset bundling and concatenation
- Image optimization and lazy loading
- Browser caching with versioned assets
- CDN for static resources
- Gzip compression

## 14. Deployment Considerations

### 14.1 Server Requirements

**Minimum Specifications**:

| Component | Specification |
|-----------|---------------|
| Web Server | Apache 2.4+ or Nginx 1.18+ |
| PHP Version | PHP 8.1+ |
| PHP Extensions | mysqli, pdo_mysql, mbstring, openssl, json, fileinfo, gd |
| Database | MySQL 8.0+ or MariaDB 10.5+ |
| Memory | 512 MB minimum, 2 GB recommended |
| Storage | 10 GB minimum for application + database |

### 14.2 Deployment Workflow

```mermaid
graph TD
    Dev[Development] --> Git[Git Repository]
    Git --> CI[Continuous Integration]
    CI --> Tests[Run Tests]
    Tests --> Build[Build Assets]
    Build --> Stage[Deploy to Staging]
    Stage --> QA[QA Testing]
    QA --> Approve{Approved?}
    Approve -->|Yes| Prod[Deploy to Production]
    Approve -->|No| Dev
    Prod --> Monitor[Monitoring]
    Monitor --> Feedback[Feedback Loop]
    Feedback --> Dev
```

### 14.3 Environment Setup

**Deployment Checklist**:
- Set appropriate file permissions (writable storage, cache directories)
- Configure environment variables
- Run database migrations
- Seed initial data (roles, permissions)
- Set up scheduled tasks (cron jobs)
- Configure log rotation
- Enable opcode caching (OPcache)
- Set up SSL certificates
- Configure firewall rules
- Set up database backups

## 15. Security Best Practices

### 15.1 Input Validation & Sanitization

**Defense in Depth**:
- Client-side validation for user experience
- Server-side validation as primary defense
- Type casting and whitelisting
- Output encoding based on context (HTML, JSON, URL)

### 15.2 Authentication Security

**Security Measures**:
- Password strength requirements
- Secure password hashing (Argon2id)
- Brute force protection with rate limiting
- Account lockout after failed attempts
- Secure session management
- HTTPS-only cookies
- Session regeneration on privilege change

### 15.3 Data Protection

**Sensitive Data Handling**:
- Encryption at rest for sensitive fields
- Encrypted database backups
- Secure file uploads with validation
- Access logging for sensitive operations
- Data retention policies
- GDPR compliance considerations

## 16. Documentation System

### 16.1 Developer Documentation

**Documentation Structure**:

| Document Type | Audience | Format |
|---------------|----------|--------|
| Framework Guide | Developers | HTML |
| API Reference | Developers | HTML with examples |
| Module Development Guide | Developers | HTML with tutorials |
| Database Schema | Developers/DBAs | HTML with ER diagrams |
| Deployment Guide | DevOps | HTML/Markdown |
| Security Guidelines | Developers | HTML |

### 16.2 Documentation Generation

**Approach**: Auto-generated from code comments and manual documentation files.

**Documentation Sections**:
- Getting Started Guide
- Framework Architecture Overview
- Core Components Reference
- Module Development Tutorial
- API Endpoint Reference
- Database Design Documentation
- Security Best Practices
- Testing Guide
- Deployment Instructions
- Troubleshooting Guide

### 16.3 Code Documentation Standards

**PHPDoc Standards**:
- Class-level documentation with purpose and usage
- Method documentation with parameters, return types, exceptions
- Property documentation with type and purpose
- Usage examples for complex functionality
- Version and author information

## 17. Extensibility Model

### 17.1 Plugin Architecture

**Plugin System Concept**: Allow third-party extensions without modifying core code.

**Plugin Lifecycle**:

```mermaid
stateDiagram-v2
    [*] --> Installed: Install Plugin
    Installed --> Enabled: Enable
    Enabled --> Running: Hooks Registered
    Running --> Disabled: Disable
    Disabled --> Enabled: Re-enable
    Disabled --> Uninstalled: Uninstall
    Uninstalled --> [*]
```

**Plugin Capabilities**:
- Register custom routes
- Add middleware
- Extend existing models
- Create database tables
- Add menu items
- Register event listeners
- Provide custom widgets

### 17.2 Hooks & Filters

**Hook System**: Allow plugins to execute code at specific points in application flow.

**Hook Types**:

| Hook Type | Purpose | Example |
|-----------|---------|---------|
| Action Hook | Execute custom code | user_registered, order_created |
| Filter Hook | Modify data before use | modify_product_price, format_address |
| View Hook | Inject content into templates | sidebar_widget, footer_content |

### 17.3 Custom Module Development

**Module Registration Process**:
- Define module manifest with metadata
- Register routes and permissions
- Register database migrations
- Define configuration defaults
- Implement module bootstrap logic

## 18. Internationalization (i18n)

### 18.1 Multi-Language Support

**Translation Strategy**:
- Language files in JSON or PHP arrays
- Key-based translation lookup
- Fallback to default language
- Parameter substitution in translations
- Pluralization support
- Date and number formatting per locale

### 18.2 Locale Management

**Supported Locales Configuration**:
- Default locale setting
- Locale detection (user preference, browser, URL)
- Locale switching mechanism
- RTL (right-to-left) language support

## 19. Reporting System

### 19.1 Report Generation

**Report Types**:

| Report Category | Examples |
|----------------|----------|
| CRM Reports | Sales pipeline, conversion rates, lead sources |
| ERP Reports | Inventory levels, financial statements, order history |
| CMS Reports | Page views, content performance, user engagement |
| PIM Reports | Product completeness, catalog coverage, pricing analysis |
| System Reports | User activity, system performance, error logs |

### 19.2 Export Formats

**Supported Formats**:
- PDF for formatted documents
- Excel (XLSX) for data analysis
- CSV for data import/export
- JSON for API consumption
- HTML for web display

## 20. Notification System

### 20.1 Notification Channels

**Multi-Channel Delivery**:

```mermaid
graph TD
    Event[System Event] --> Notifier[Notification Manager]
    Notifier --> Email[Email Channel]
    Notifier --> InApp[In-App Channel]
    Notifier --> SMS[SMS Channel]
    Notifier --> Push[Push Notification]
    
    Email --> Queue[Email Queue]
    SMS --> Provider[SMS Provider API]
    InApp --> DB[Database Storage]
    Push --> Service[Push Service]
```

### 20.2 Notification Preferences

**User Control**:
- Per-channel notification preferences
- Event-specific notification settings
- Notification frequency control (instant, daily digest, weekly)
- Do-not-disturb schedules

## 21. Workflow Engine

### 21.1 Business Process Automation

**Workflow Capabilities**:
- Visual workflow designer (future enhancement)
- Conditional branching based on data
- Multi-step approval processes
- Automated task assignment
- Deadline and reminder management
- Workflow status tracking

### 21.2 Common Workflow Scenarios

| Module | Workflow Example |
|--------|------------------|
| CRM | Lead approval, opportunity pipeline stages |
| ERP | Purchase order approval, expense reimbursement |
| CMS | Content approval, publication scheduling |
| PIM | Product enrichment, catalog publication |

## 22. System Integration

### 22.1 Third-Party Integration Strategy

**Integration Approaches**:
- RESTful API consumption
- Webhook receivers for event notifications
- File-based data exchange (CSV, XML, JSON)
- Database synchronization
- Message queue integration

### 22.2 Common Integration Points

**External Systems**:
- Email marketing platforms
- Payment gateways
- Shipping carriers
- Accounting systems
- E-commerce platforms
- Social media platforms
- Analytics services

## 23. Backup & Recovery

### 23.1 Backup Strategy

**Backup Components**:

| Component | Frequency | Retention |
|-----------|-----------|-----------|
| Database | Daily (automated) | 30 days |
| Uploaded Files | Daily (incremental) | 30 days |
| Application Code | On deployment | Per version |
| Configuration | On change | All versions |

### 23.2 Disaster Recovery

**Recovery Procedures**:
- Database restore from backup
- File restore from backup
- Application redeployment
- Configuration restoration
- Recovery time objective (RTO): 4 hours
- Recovery point objective (RPO): 24 hours

## 24. Scalability Considerations

### 24.1 Horizontal Scaling

**Multi-Server Architecture**:

```mermaid
graph TB
    LB[Load Balancer] --> App1[App Server 1]
    LB --> App2[App Server 2]
    LB --> App3[App Server 3]
    
    App1 --> Cache[Shared Cache - Redis]
    App2 --> Cache
    App3 --> Cache
    
    App1 --> Session[Shared Session Storage]
    App2 --> Session
    App3 --> Session
    
    App1 --> DBM[Database Master]
    App2 --> DBM
    App3 --> DBM
    
    DBM --> DBS1[Database Slave 1]
    DBM --> DBS2[Database Slave 2]
    
    App1 -.Read.-> DBS1
    App2 -.Read.-> DBS2
    App3 -.Read.-> DBS1
```

### 24.2 Caching Layer

**Distributed Caching**:
- Redis or Memcached for shared cache
- Session storage in cache
- Database query result caching
- API response caching

### 24.3 Database Scaling

**Strategies**:
- Master-slave replication for read scaling
- Database partitioning for large tables
- Table archiving for historical data
- Connection pooling optimization
