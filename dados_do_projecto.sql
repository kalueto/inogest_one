--
-- PostgreSQL database dump
--

\restrict iOYhOp2CcNjENGWG3OJsxMDQtK2IdDVaYD6LTTTdalIpbD0sIxk2DYPabTjnXUt

-- Dumped from database version 18.3
-- Dumped by pg_dump version 18.3

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.vitrine_inventories DROP CONSTRAINT IF EXISTS vitrine_inventories_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.vitrine_inventories DROP CONSTRAINT IF EXISTS vitrine_inventories_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.vitrine_inventories DROP CONSTRAINT IF EXISTS vitrine_inventories_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_profile_id_foreign;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.suppliers DROP CONSTRAINT IF EXISTS suppliers_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.supplier_histories DROP CONSTRAINT IF EXISTS supplier_histories_supplier_id_foreign;
ALTER TABLE IF EXISTS ONLY public.shift_inventories DROP CONSTRAINT IF EXISTS shift_inventories_validated_by_foreign;
ALTER TABLE IF EXISTS ONLY public.shift_inventories DROP CONSTRAINT IF EXISTS shift_inventories_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.shift_inventories DROP CONSTRAINT IF EXISTS shift_inventories_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.shift_inventories DROP CONSTRAINT IF EXISTS shift_inventories_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.sales_mirrors DROP CONSTRAINT IF EXISTS sales_mirrors_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.sales_mirrors DROP CONSTRAINT IF EXISTS sales_mirrors_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.sales_mirrors DROP CONSTRAINT IF EXISTS sales_mirrors_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.sales_mirrors DROP CONSTRAINT IF EXISTS sales_mirrors_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_requests DROP CONSTRAINT IF EXISTS purchase_requests_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_requests DROP CONSTRAINT IF EXISTS purchase_requests_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_requests DROP CONSTRAINT IF EXISTS purchase_requests_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_request_items DROP CONSTRAINT IF EXISTS purchase_request_items_purchase_request_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_request_items DROP CONSTRAINT IF EXISTS purchase_request_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_request_items DROP CONSTRAINT IF EXISTS purchase_request_items_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_plans DROP CONSTRAINT IF EXISTS purchase_plans_manager_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_plans DROP CONSTRAINT IF EXISTS purchase_plans_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_plan_requests DROP CONSTRAINT IF EXISTS purchase_plan_requests_purchase_request_id_foreign;
ALTER TABLE IF EXISTS ONLY public.purchase_plan_requests DROP CONSTRAINT IF EXISTS purchase_plan_requests_purchase_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.profiles DROP CONSTRAINT IF EXISTS profiles_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.profiles DROP CONSTRAINT IF EXISTS profiles_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.movements DROP CONSTRAINT IF EXISTS movements_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.movements DROP CONSTRAINT IF EXISTS movements_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.movements DROP CONSTRAINT IF EXISTS movements_approved_by_foreign;
ALTER TABLE IF EXISTS ONLY public.lots DROP CONSTRAINT IF EXISTS lots_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.lots DROP CONSTRAINT IF EXISTS lots_invoice_id_foreign;
ALTER TABLE IF EXISTS ONLY public.lots DROP CONSTRAINT IF EXISTS lots_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.loss_controls DROP CONSTRAINT IF EXISTS loss_controls_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.loss_controls DROP CONSTRAINT IF EXISTS loss_controls_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.loss_controls DROP CONSTRAINT IF EXISTS loss_controls_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.invoices DROP CONSTRAINT IF EXISTS invoices_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.invoice_items DROP CONSTRAINT IF EXISTS invoice_items_invoice_id_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_requests DROP CONSTRAINT IF EXISTS internal_requests_requested_by_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_requests DROP CONSTRAINT IF EXISTS internal_requests_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_requests DROP CONSTRAINT IF EXISTS internal_requests_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_requests DROP CONSTRAINT IF EXISTS internal_requests_approved_by_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_request_items DROP CONSTRAINT IF EXISTS internal_request_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_request_items DROP CONSTRAINT IF EXISTS internal_request_items_internal_request_id_foreign;
ALTER TABLE IF EXISTS ONLY public.internal_request_items DROP CONSTRAINT IF EXISTS internal_request_items_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.departments DROP CONSTRAINT IF EXISTS departments_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.company_subscriptions DROP CONSTRAINT IF EXISTS company_subscriptions_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.cash_boxes DROP CONSTRAINT IF EXISTS cash_boxes_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.cash_boxes DROP CONSTRAINT IF EXISTS cash_boxes_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bom_items DROP CONSTRAINT IF EXISTS bom_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bom_items DROP CONSTRAINT IF EXISTS bom_items_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bom_items DROP CONSTRAINT IF EXISTS bom_items_bom_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bill_of_materials DROP CONSTRAINT IF EXISTS bill_of_materials_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bill_of_materials DROP CONSTRAINT IF EXISTS bill_of_materials_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.bill_of_materials DROP CONSTRAINT IF EXISTS bill_of_materials_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.bill_of_materials DROP CONSTRAINT IF EXISTS bill_of_materials_area_id_foreign;
ALTER TABLE IF EXISTS ONLY public.balances DROP CONSTRAINT IF EXISTS balances_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.balances DROP CONSTRAINT IF EXISTS balances_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.balance_transactions DROP CONSTRAINT IF EXISTS balance_transactions_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.balance_transactions DROP CONSTRAINT IF EXISTS balance_transactions_approved_by_foreign;
ALTER TABLE IF EXISTS ONLY public.audits DROP CONSTRAINT IF EXISTS audits_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.audits DROP CONSTRAINT IF EXISTS audits_actor_id_foreign;
ALTER TABLE IF EXISTS ONLY public.areas DROP CONSTRAINT IF EXISTS areas_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.areas DROP CONSTRAINT IF EXISTS areas_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.area_inventories DROP CONSTRAINT IF EXISTS area_inventories_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.area_inventories DROP CONSTRAINT IF EXISTS area_inventories_company_id_foreign;
ALTER TABLE IF EXISTS ONLY public.area_inventories DROP CONSTRAINT IF EXISTS area_inventories_area_id_foreign;
DROP INDEX IF EXISTS public.vitrine_inventories_company_id_area_id_index;
DROP INDEX IF EXISTS public.shift_inventories_company_id_status_index;
DROP INDEX IF EXISTS public.shift_inventories_company_id_shift_date_index;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.sales_mirrors_user_id_index;
DROP INDEX IF EXISTS public.sales_mirrors_product_id_index;
DROP INDEX IF EXISTS public.sales_mirrors_company_id_index;
DROP INDEX IF EXISTS public.sales_mirrors_area_id_index;
DROP INDEX IF EXISTS public.purchase_requests_company_id_status_created_at_index;
DROP INDEX IF EXISTS public.purchase_requests_area_id_status_index;
DROP INDEX IF EXISTS public.purchase_request_items_product_id_index;
DROP INDEX IF EXISTS public.purchase_request_items_company_id_purchase_request_id_index;
DROP INDEX IF EXISTS public.purchase_plans_manager_id_index;
DROP INDEX IF EXISTS public.purchase_plans_company_id_status_created_at_index;
DROP INDEX IF EXISTS public.profiles_company_id_is_active_index;
DROP INDEX IF EXISTS public.movements_type_index;
DROP INDEX IF EXISTS public.movements_product_id_created_at_index;
DROP INDEX IF EXISTS public.movements_created_at_index;
DROP INDEX IF EXISTS public.movements_company_id_type_created_at_index;
DROP INDEX IF EXISTS public.movements_company_id_area_id_created_at_index;
DROP INDEX IF EXISTS public.movements_area_index;
DROP INDEX IF EXISTS public.loss_controls_company_id_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.invoices_created_at_index;
DROP INDEX IF EXISTS public.invoice_items_category_index;
DROP INDEX IF EXISTS public.internal_requests_company_id_area_id_status_index;
DROP INDEX IF EXISTS public.idx_type_category_company;
DROP INDEX IF EXISTS public.idx_lots_area_product;
DROP INDEX IF EXISTS public.idx_locked_company;
DROP INDEX IF EXISTS public.idx_creator_date;
DROP INDEX IF EXISTS public.idx_company_date_status;
DROP INDEX IF EXISTS public.idx_area_quantity;
DROP INDEX IF EXISTS public.departments_company_id_name_index;
DROP INDEX IF EXISTS public.companies_deleted_at_index;
DROP INDEX IF EXISTS public.cash_boxes_company_id_transaction_type_index;
DROP INDEX IF EXISTS public.cash_boxes_company_id_date_index;
DROP INDEX IF EXISTS public.cache_locks_expiration_index;
DROP INDEX IF EXISTS public.cache_expiration_index;
DROP INDEX IF EXISTS public.bom_items_product_name_index;
DROP INDEX IF EXISTS public.bom_items_company_id_product_id_index;
DROP INDEX IF EXISTS public.bom_items_bom_id_sort_order_index;
DROP INDEX IF EXISTS public.bill_of_materials_company_id_product_id_index;
DROP INDEX IF EXISTS public.bill_of_materials_company_id_is_active_index;
DROP INDEX IF EXISTS public.bill_of_materials_company_id_category_index;
DROP INDEX IF EXISTS public.bill_of_materials_company_id_area_id_index;
DROP INDEX IF EXISTS public.balances_company_id_date_index;
DROP INDEX IF EXISTS public.balances_company_id_created_at_index;
DROP INDEX IF EXISTS public.balance_transactions_transaction_date_index;
DROP INDEX IF EXISTS public.balance_transactions_source_type_source_id_approval_status_inde;
DROP INDEX IF EXISTS public.balance_transactions_reference_type_reference_id_index;
DROP INDEX IF EXISTS public.balance_transactions_company_id_source_type_source_id_index;
DROP INDEX IF EXISTS public.balance_transactions_company_id_invoice_id_index;
DROP INDEX IF EXISTS public.balance_transactions_category_index;
DROP INDEX IF EXISTS public.audits_company_id_index;
DROP INDEX IF EXISTS public.audits_company_id_action_index;
DROP INDEX IF EXISTS public.audits_auditable_type_index;
DROP INDEX IF EXISTS public.audits_auditable_type_auditable_id_index;
DROP INDEX IF EXISTS public.audits_auditable_id_index;
DROP INDEX IF EXISTS public.audits_actor_id_created_at_index;
DROP INDEX IF EXISTS public.audits_action_index;
DROP INDEX IF EXISTS public.areas_company_id_is_active_index;
DROP INDEX IF EXISTS public.areas_code_index;
DROP INDEX IF EXISTS public.area_inventories_company_id_index;
ALTER TABLE IF EXISTS ONLY public.vitrine_inventories DROP CONSTRAINT IF EXISTS vitrine_inventories_pkey;
ALTER TABLE IF EXISTS ONLY public.vitrine_inventories DROP CONSTRAINT IF EXISTS vitrine_inventories_company_id_area_id_product_id_unique;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_company_id_unique;
ALTER TABLE IF EXISTS ONLY public.area_inventories DROP CONSTRAINT IF EXISTS uq_area_product;
ALTER TABLE IF EXISTS ONLY public.suppliers DROP CONSTRAINT IF EXISTS suppliers_pkey;
ALTER TABLE IF EXISTS ONLY public.supplier_histories DROP CONSTRAINT IF EXISTS supplier_histories_pkey;
ALTER TABLE IF EXISTS ONLY public.shift_inventories DROP CONSTRAINT IF EXISTS shift_inventories_pkey;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.sales_mirrors DROP CONSTRAINT IF EXISTS sales_mirrors_pkey;
ALTER TABLE IF EXISTS ONLY public.purchase_requests DROP CONSTRAINT IF EXISTS purchase_requests_pkey;
ALTER TABLE IF EXISTS ONLY public.purchase_request_items DROP CONSTRAINT IF EXISTS purchase_request_items_pkey;
ALTER TABLE IF EXISTS ONLY public.purchase_plans DROP CONSTRAINT IF EXISTS purchase_plans_pkey;
ALTER TABLE IF EXISTS ONLY public.purchase_plan_requests DROP CONSTRAINT IF EXISTS purchase_plan_requests_pkey;
ALTER TABLE IF EXISTS ONLY public.profiles DROP CONSTRAINT IF EXISTS profiles_pkey;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_pkey;
ALTER TABLE IF EXISTS ONLY public.purchase_plan_requests DROP CONSTRAINT IF EXISTS plan_request_unique;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.movements DROP CONSTRAINT IF EXISTS movements_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.lots DROP CONSTRAINT IF EXISTS lots_pkey;
ALTER TABLE IF EXISTS ONLY public.lots DROP CONSTRAINT IF EXISTS lots_internal_code_unique;
ALTER TABLE IF EXISTS ONLY public.loss_controls DROP CONSTRAINT IF EXISTS loss_controls_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.invoices DROP CONSTRAINT IF EXISTS invoices_pkey;
ALTER TABLE IF EXISTS ONLY public.invoice_items DROP CONSTRAINT IF EXISTS invoice_items_pkey;
ALTER TABLE IF EXISTS ONLY public.internal_requests DROP CONSTRAINT IF EXISTS internal_requests_pkey;
ALTER TABLE IF EXISTS ONLY public.internal_request_items DROP CONSTRAINT IF EXISTS internal_request_items_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.departments DROP CONSTRAINT IF EXISTS departments_pkey;
ALTER TABLE IF EXISTS ONLY public.company_subscriptions DROP CONSTRAINT IF EXISTS company_subscriptions_pkey;
ALTER TABLE IF EXISTS ONLY public.companies DROP CONSTRAINT IF EXISTS companies_slug_unique;
ALTER TABLE IF EXISTS ONLY public.companies DROP CONSTRAINT IF EXISTS companies_pkey;
ALTER TABLE IF EXISTS ONLY public.companies DROP CONSTRAINT IF EXISTS companies_nif_unique;
ALTER TABLE IF EXISTS ONLY public.cash_boxes DROP CONSTRAINT IF EXISTS cash_boxes_pkey;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.bom_items DROP CONSTRAINT IF EXISTS bom_items_pkey;
ALTER TABLE IF EXISTS ONLY public.bill_of_materials DROP CONSTRAINT IF EXISTS bill_of_materials_pkey;
ALTER TABLE IF EXISTS ONLY public.balances DROP CONSTRAINT IF EXISTS balances_pkey;
ALTER TABLE IF EXISTS ONLY public.balance_transactions DROP CONSTRAINT IF EXISTS balance_transactions_pkey;
ALTER TABLE IF EXISTS ONLY public.audits DROP CONSTRAINT IF EXISTS audits_pkey;
ALTER TABLE IF EXISTS ONLY public.areas DROP CONSTRAINT IF EXISTS areas_pkey;
ALTER TABLE IF EXISTS ONLY public.area_inventories DROP CONSTRAINT IF EXISTS area_inventories_pkey;
ALTER TABLE IF EXISTS public.vitrine_inventories ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.vitrine_inventories_id_seq;
DROP TABLE IF EXISTS public.vitrine_inventories;
DROP TABLE IF EXISTS public.users;
DROP TABLE IF EXISTS public.suppliers;
DROP TABLE IF EXISTS public.supplier_histories;
DROP TABLE IF EXISTS public.shift_inventories;
DROP TABLE IF EXISTS public.sessions;
DROP TABLE IF EXISTS public.sales_mirrors;
DROP TABLE IF EXISTS public.purchase_requests;
DROP TABLE IF EXISTS public.purchase_request_items;
DROP TABLE IF EXISTS public.purchase_plans;
DROP TABLE IF EXISTS public.purchase_plan_requests;
DROP TABLE IF EXISTS public.profiles;
DROP TABLE IF EXISTS public.products;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP TABLE IF EXISTS public.movements;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP TABLE IF EXISTS public.lots;
DROP TABLE IF EXISTS public.loss_controls;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP TABLE IF EXISTS public.invoices;
DROP TABLE IF EXISTS public.invoice_items;
DROP TABLE IF EXISTS public.internal_requests;
DROP TABLE IF EXISTS public.internal_request_items;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP TABLE IF EXISTS public.departments;
DROP TABLE IF EXISTS public.company_subscriptions;
DROP TABLE IF EXISTS public.companies;
DROP TABLE IF EXISTS public.cash_boxes;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP TABLE IF EXISTS public.bom_items;
DROP TABLE IF EXISTS public.bill_of_materials;
DROP TABLE IF EXISTS public.balances;
DROP TABLE IF EXISTS public.balance_transactions;
DROP TABLE IF EXISTS public.audits;
DROP TABLE IF EXISTS public.areas;
DROP TABLE IF EXISTS public.area_inventories;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: area_inventories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.area_inventories (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    area_id uuid NOT NULL,
    product_id uuid NOT NULL,
    quantity numeric(10,3) DEFAULT '0'::numeric NOT NULL,
    unit character varying(20) NOT NULL,
    average_cost numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.area_inventories OWNER TO postgres;

--
-- Name: COLUMN area_inventories.average_cost; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.area_inventories.average_cost IS 'Custo médio ponderado';


--
-- Name: areas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.areas (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    name character varying(191) NOT NULL,
    description text,
    responsible character varying(191),
    budget numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    code character varying(10)
);


ALTER TABLE public.areas OWNER TO postgres;

--
-- Name: audits; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.audits (
    id uuid NOT NULL,
    company_id uuid,
    auditable_type character varying(191) NOT NULL,
    auditable_id uuid NOT NULL,
    action character varying(50) NOT NULL,
    actor_id uuid,
    actor_role character varying(50),
    before json,
    after json,
    audit_note text,
    ip_address inet,
    user_agent character varying(191),
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.audits OWNER TO postgres;

--
-- Name: balance_transactions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.balance_transactions (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    source_type character varying(191) NOT NULL,
    source_id uuid NOT NULL,
    type character varying(191) NOT NULL,
    amount numeric(18,2) NOT NULL,
    balance_before numeric(18,2) NOT NULL,
    balance_after numeric(18,2) NOT NULL,
    description character varying(191) NOT NULL,
    reference character varying(191),
    invoice_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    approval_status character varying(20) DEFAULT 'APPROVED'::character varying NOT NULL,
    approved_by uuid,
    approved_at timestamp(0) without time zone,
    is_locked boolean DEFAULT false NOT NULL,
    voucher_path character varying(255),
    voucher_number character varying(100),
    payment_method character varying(100),
    category character varying(100),
    metadata json,
    reference_type character varying(255),
    reference_id uuid,
    transaction_date date
);


ALTER TABLE public.balance_transactions OWNER TO postgres;

--
-- Name: balances; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.balances (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    date date NOT NULL,
    initial_balance numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    transferred_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    total_purchases numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    final_balance numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    voucher_number character varying(191),
    approved_by character varying(191),
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    period character varying(191),
    period_start date,
    period_end date,
    total_deposits numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    total_expenses numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    current_balance numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    status character varying(20) DEFAULT 'OPEN'::character varying NOT NULL,
    notes character varying(500),
    voucher_file character varying(191)
);


ALTER TABLE public.balances OWNER TO postgres;

--
-- Name: bill_of_materials; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bill_of_materials (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    area_id uuid,
    name character varying(191) NOT NULL,
    category character varying(191),
    portion_quantity integer DEFAULT 1 NOT NULL,
    total_cost numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    selling_price numeric(15,2),
    preparation_method text,
    recipe_date date,
    version character varying(191) DEFAULT '1.0'::character varying NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    product_id uuid
);


ALTER TABLE public.bill_of_materials OWNER TO postgres;

--
-- Name: bom_items; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bom_items (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    bom_id uuid NOT NULL,
    product_id uuid,
    product_name character varying(191) NOT NULL,
    quantity_used numeric(10,3) NOT NULL,
    gross_weight numeric(10,3) DEFAULT '0'::numeric NOT NULL,
    net_weight numeric(10,3) DEFAULT '0'::numeric NOT NULL,
    unit character varying(10) DEFAULT 'gr'::character varying NOT NULL,
    fc numeric(8,4) DEFAULT '1'::numeric NOT NULL,
    unit_price numeric(12,4) DEFAULT '0'::numeric NOT NULL,
    total_cost numeric(12,2) DEFAULT '0'::numeric NOT NULL,
    waste_percentage numeric(6,2) DEFAULT '0'::numeric NOT NULL,
    yield_percentage numeric(6,2) DEFAULT '100'::numeric NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.bom_items OWNER TO postgres;

--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(191) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(191) NOT NULL,
    owner character varying(191) NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: cash_boxes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cash_boxes (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    date date NOT NULL,
    amount numeric(15,2) NOT NULL,
    transaction_type character varying(191) NOT NULL,
    description character varying(191) NOT NULL,
    responsible character varying(191),
    reference_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.cash_boxes OWNER TO postgres;

--
-- Name: companies; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.companies (
    id uuid NOT NULL,
    name character varying(191) NOT NULL,
    slug character varying(191) NOT NULL,
    nif character varying(191),
    email character varying(191),
    phone character varying(191),
    logo character varying(191),
    plan character varying(255) DEFAULT 'base'::character varying NOT NULL,
    status character varying(255) DEFAULT 'trial'::character varying NOT NULL,
    subscription_ends_at timestamp(0) without time zone,
    trial_ends_at timestamp(0) without time zone,
    settings json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    is_active boolean DEFAULT true NOT NULL,
    plan_name character varying(191) DEFAULT 'free'::character varying NOT NULL,
    plan_item_limit integer DEFAULT 20 NOT NULL,
    address text,
    CONSTRAINT companies_status_check CHECK (((status)::text = ANY ((ARRAY['active'::character varying, 'trial'::character varying, 'suspended'::character varying])::text[])))
);


ALTER TABLE public.companies OWNER TO postgres;

--
-- Name: company_subscriptions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.company_subscriptions (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    plan_name character varying(191) NOT NULL,
    amount numeric(15,2) NOT NULL,
    currency character varying(191) DEFAULT 'AOA'::character varying NOT NULL,
    status character varying(191) DEFAULT 'active'::character varying NOT NULL,
    starts_at timestamp(0) without time zone NOT NULL,
    ends_at timestamp(0) without time zone,
    payment_method character varying(191),
    invoice_number character varying(191),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.company_subscriptions OWNER TO postgres;

--
-- Name: departments; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.departments (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    name character varying(191) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.departments OWNER TO postgres;

--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(191) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: internal_request_items; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.internal_request_items (
    id uuid NOT NULL,
    company_id uuid,
    internal_request_id uuid NOT NULL,
    product_id uuid NOT NULL,
    quantity_requested numeric(10,2) NOT NULL,
    quantity_approved numeric(10,2),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.internal_request_items OWNER TO postgres;

--
-- Name: internal_requests; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.internal_requests (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    requested_by uuid NOT NULL,
    approved_by uuid,
    department character varying(191),
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    notes text,
    approved_at timestamp(0) without time zone,
    delivered_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    area_id uuid,
    CONSTRAINT internal_requests_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying, 'delivered'::character varying])::text[])))
);


ALTER TABLE public.internal_requests OWNER TO postgres;

--
-- Name: invoice_items; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.invoice_items (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    invoice_id uuid NOT NULL,
    product_name character varying(191) NOT NULL,
    quantity numeric(15,3) NOT NULL,
    unit character varying(191) DEFAULT 'Un'::character varying NOT NULL,
    unit_price numeric(15,2) NOT NULL,
    total_price numeric(15,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    category character varying(191),
    expiration_date date,
    minimum_stock numeric(15,3) DEFAULT '0'::numeric NOT NULL,
    batch_code character varying(191)
);


ALTER TABLE public.invoice_items OWNER TO postgres;

--
-- Name: invoices; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.invoices (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    supplier_id uuid,
    invoice_number character varying(191) NOT NULL,
    issue_date date NOT NULL,
    purchase_date date,
    total_amount numeric(18,2) DEFAULT '0'::numeric NOT NULL,
    status character varying(191) DEFAULT 'DRAFT'::character varying NOT NULL,
    notes text,
    created_by uuid NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.invoices OWNER TO postgres;

--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(191) NOT NULL,
    name character varying(191) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(191) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: loss_controls; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.loss_controls (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    user_id uuid NOT NULL,
    product_id uuid NOT NULL,
    quantity numeric(15,2) NOT NULL,
    unit_cost numeric(15,2) NOT NULL,
    total_loss_value numeric(15,2) NOT NULL,
    reason character varying(191) NOT NULL,
    notes text,
    date_occurrence date NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.loss_controls OWNER TO postgres;

--
-- Name: lots; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.lots (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    invoice_id uuid NOT NULL,
    product_id uuid NOT NULL,
    internal_code character varying(191) NOT NULL,
    initial_quantity numeric(15,3) NOT NULL,
    current_quantity numeric(15,3) NOT NULL,
    unit_cost numeric(15,2) NOT NULL,
    expiration_date date,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    area_id uuid
);


ALTER TABLE public.lots OWNER TO postgres;

--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(191) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: movements; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.movements (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    product_id uuid NOT NULL,
    lot_id uuid,
    type character varying(191) NOT NULL,
    quantity numeric(15,3) NOT NULL,
    balance_after numeric(15,3) NOT NULL,
    reference character varying(191),
    user_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    unit_price numeric(15,2),
    total numeric(15,2),
    area character varying(100),
    approved_by uuid,
    notes text,
    area_id uuid
);


ALTER TABLE public.movements OWNER TO postgres;

--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(191) NOT NULL,
    token character varying(191) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: products; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.products (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    name character varying(191) NOT NULL,
    category character varying(191) DEFAULT 'Outros'::character varying NOT NULL,
    barcode character varying(191),
    unit character varying(191) DEFAULT 'Un'::character varying NOT NULL,
    unit_price numeric(15,2),
    min_stock numeric(15,3) DEFAULT '0'::numeric NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.products OWNER TO postgres;

--
-- Name: profiles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.profiles (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    created_by uuid NOT NULL,
    name character varying(191) NOT NULL,
    role character varying(191) DEFAULT 'utilizador'::character varying NOT NULL,
    description text,
    permissions json,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.profiles OWNER TO postgres;

--
-- Name: purchase_plan_requests; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.purchase_plan_requests (
    id uuid NOT NULL,
    purchase_plan_id uuid NOT NULL,
    purchase_request_id uuid NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.purchase_plan_requests OWNER TO postgres;

--
-- Name: purchase_plans; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.purchase_plans (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    manager_id uuid NOT NULL,
    status character varying(255) DEFAULT 'rascunho'::character varying NOT NULL,
    valor_total_plano numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    data_prevista date,
    observacoes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT purchase_plans_status_check CHECK (((status)::text = ANY ((ARRAY['rascunho'::character varying, 'aprovado'::character varying, 'em_compras'::character varying, 'concluido'::character varying])::text[])))
);


ALTER TABLE public.purchase_plans OWNER TO postgres;

--
-- Name: purchase_request_items; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.purchase_request_items (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    purchase_request_id uuid NOT NULL,
    product_id uuid NOT NULL,
    quantity numeric(10,2) NOT NULL,
    last_price numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    subtotal_estimado numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.purchase_request_items OWNER TO postgres;

--
-- Name: COLUMN purchase_request_items.last_price; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.purchase_request_items.last_price IS 'Preço capturado no momento do pedido';


--
-- Name: purchase_requests; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.purchase_requests (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    area_id uuid NOT NULL,
    user_id uuid NOT NULL,
    status character varying(255) DEFAULT 'pendente'::character varying NOT NULL,
    total_estimado numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    observacoes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT purchase_requests_status_check CHECK (((status)::text = ANY ((ARRAY['pendente'::character varying, 'validado'::character varying, 'rejeitado'::character varying, 'em_plano'::character varying])::text[])))
);


ALTER TABLE public.purchase_requests OWNER TO postgres;

--
-- Name: sales_mirrors; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sales_mirrors (
    id uuid NOT NULL,
    company_id uuid,
    product_id uuid,
    sale_date date NOT NULL,
    quantity_sold numeric(16,2) DEFAULT '0'::numeric NOT NULL,
    amount numeric(16,2) DEFAULT '0'::numeric NOT NULL,
    user_id uuid,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    product_name_raw character varying(191),
    bom_matched boolean DEFAULT false NOT NULL,
    import_source character varying(191),
    area_id uuid
);


ALTER TABLE public.sales_mirrors OWNER TO postgres;

--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(191) NOT NULL,
    user_id uuid,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: shift_inventories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.shift_inventories (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    user_id uuid NOT NULL,
    area_id uuid,
    shift_name character varying(191) NOT NULL,
    shift_date date NOT NULL,
    responsible character varying(191) NOT NULL,
    status character varying(255) DEFAULT 'aberto'::character varying NOT NULL,
    total_sales_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    total_deviation_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    notes text,
    validated_by uuid,
    validated_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT shift_inventories_status_check CHECK (((status)::text = ANY ((ARRAY['aberto'::character varying, 'fechado'::character varying, 'validado'::character varying])::text[])))
);


ALTER TABLE public.shift_inventories OWNER TO postgres;

--
-- Name: supplier_histories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.supplier_histories (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    supplier_id uuid NOT NULL,
    action character varying(191) NOT NULL,
    details text,
    user_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.supplier_histories OWNER TO postgres;

--
-- Name: suppliers; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.suppliers (
    id uuid NOT NULL,
    company_id uuid NOT NULL,
    company_name character varying(191) NOT NULL,
    nif character varying(191),
    email character varying(191),
    phone character varying(191),
    address text,
    bank_name character varying(191),
    agency character varying(191),
    account character varying(191),
    account_digit character varying(191),
    is_active boolean DEFAULT true NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.suppliers OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id uuid NOT NULL,
    company_id uuid,
    name character varying(191) NOT NULL,
    email character varying(191) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(191) NOT NULL,
    role character varying(50) DEFAULT 'operador'::character varying NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    profile_id uuid,
    area_id uuid,
    phone character varying(191),
    "position" character varying(191),
    department character varying(191),
    permissions json,
    is_active boolean DEFAULT true NOT NULL,
    avatar character varying(191),
    CONSTRAINT users_role_check CHECK (((role)::text = ANY (ARRAY[('super_admin'::character varying)::text, ('admin'::character varying)::text, ('manager'::character varying)::text, ('user'::character varying)::text])))
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: vitrine_inventories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vitrine_inventories (
    id bigint NOT NULL,
    company_id uuid NOT NULL,
    area_id uuid NOT NULL,
    product_id uuid NOT NULL,
    quantity numeric(10,3) DEFAULT '0'::numeric NOT NULL,
    unit character varying(10) NOT NULL,
    average_cost numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    sale_price numeric(10,2),
    sales_count integer DEFAULT 0 NOT NULL,
    total_sales_amount numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    last_sale_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.vitrine_inventories OWNER TO postgres;

--
-- Name: vitrine_inventories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vitrine_inventories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.vitrine_inventories_id_seq OWNER TO postgres;

--
-- Name: vitrine_inventories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vitrine_inventories_id_seq OWNED BY public.vitrine_inventories.id;


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: vitrine_inventories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories ALTER COLUMN id SET DEFAULT nextval('public.vitrine_inventories_id_seq'::regclass);


--
-- Data for Name: area_inventories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.area_inventories (id, company_id, area_id, product_id, quantity, unit, average_cost, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: areas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.areas (id, company_id, created_by, name, description, responsible, budget, is_active, created_at, updated_at, deleted_at, code) FROM stdin;
a1bd2c47-605a-44a1-bc45-640b6fa38a16	a1bcdb68-b295-471d-8507-fff8a34af870	a1bb5716-b622-43b6-b265-9db16915fb88	Cozinha	\N	Amador MArcos	0.00	t	2026-05-09 14:57:17	2026-05-09 14:57:17	\N	\N
\.


--
-- Data for Name: audits; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.audits (id, company_id, auditable_type, auditable_id, action, actor_id, actor_role, before, after, audit_note, ip_address, user_agent, created_at) FROM stdin;
a1bd396d-3035-4f23-8a96-5b6ce4547ed7	a1bcdb68-b295-471d-8507-fff8a34af870	App\\Models\\Invoice	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	created	a1bb5716-b622-43b6-b265-9db16915fb88	manager	\N	{"supplier_id":"a1bd390e-ed30-4e45-aa93-71c9206d80a5","invoice_number":"FT 02\\/2026","issue_date":"2026-05-09 00:00:00","purchase_date":"2026-05-09 00:00:00","total_amount":165600,"status":"DRAFT","notes":null,"created_by":"a1bb5716-b622-43b6-b265-9db16915fb88","id":"a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2","company_id":"a1bcdb68-b295-471d-8507-fff8a34af870","updated_at":"2026-05-09 15:34:03","created_at":"2026-05-09 15:34:03"}	Invoice criada com 3 itens, total: 165600 KZ	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0	2026-05-09 15:34:03
a1bd3979-1f56-468b-a075-fa0a6333ba7b	a1bcdb68-b295-471d-8507-fff8a34af870	App\\Models\\Invoice	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	finalized	a1bb5716-b622-43b6-b265-9db16915fb88	manager	\N	{"id":"a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2","company_id":"a1bcdb68-b295-471d-8507-fff8a34af870","supplier_id":"a1bd390e-ed30-4e45-aa93-71c9206d80a5","invoice_number":"FT 02\\/2026","issue_date":"2026-05-09","purchase_date":"2026-05-09","total_amount":"165600.00","status":"FINALIZED","notes":null,"created_by":"a1bb5716-b622-43b6-b265-9db16915fb88","created_at":"2026-05-09 15:34:03","updated_at":"2026-05-09 15:34:11"}	Pagamento via BALANCE, valor: 165600 KZ	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0	2026-05-09 15:34:11
\.


--
-- Data for Name: balance_transactions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.balance_transactions (id, company_id, created_by, source_type, source_id, type, amount, balance_before, balance_after, description, reference, invoice_id, created_at, updated_at, approval_status, approved_by, approved_at, is_locked, voucher_path, voucher_number, payment_method, category, metadata, reference_type, reference_id, transaction_date) FROM stdin;
\.


--
-- Data for Name: balances; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.balances (id, company_id, created_by, date, initial_balance, transferred_amount, total_purchases, final_balance, voucher_number, approved_by, description, created_at, updated_at, deleted_at, period, period_start, period_end, total_deposits, total_expenses, current_balance, status, notes, voucher_file) FROM stdin;
a1bd396d-3abc-425e-b4d4-cf93657b7071	a1bcdb68-b295-471d-8507-fff8a34af870	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09	0.00	0.00	331200.00	-331200.00	\N	\N	\N	2026-05-09 15:34:03	2026-05-09 15:34:03	\N	\N	\N	\N	0.00	0.00	0.00	OPEN	\N	\N
\.


--
-- Data for Name: bill_of_materials; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bill_of_materials (id, company_id, created_by, area_id, name, category, portion_quantity, total_cost, selling_price, preparation_method, recipe_date, version, is_active, created_at, updated_at, deleted_at, product_id) FROM stdin;
a1bcdbb9-609b-413f-a0b1-1a436c9bc911	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdb6a-2a57-4749-9e72-0bae8ba3f45d	\N	Arroz de Marisco	Pratos Principais	10	0.00	5000.00	Refogar cebola e alho, adicionar arroz e camarão	2026-05-09	1	t	2026-05-09 11:12:02	2026-05-09 11:12:02	\N	\N
a1bcdbf2-5c32-4477-a9ce-52db880f64a7	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdb6a-2a57-4749-9e72-0bae8ba3f45d	\N	Arroz de Marisco Teste	Pratos Principais	10	5600.00	5000.00	Refogar cebola e alho, adicionar arroz e camarão	2026-05-09	1	t	2026-05-09 11:12:40	2026-05-09 11:12:40	\N	\N
\.


--
-- Data for Name: bom_items; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bom_items (id, company_id, bom_id, product_id, product_name, quantity_used, gross_weight, net_weight, unit, fc, unit_price, total_cost, waste_percentage, yield_percentage, sort_order, created_at, updated_at) FROM stdin;
a1bcdbf2-ed22-4c47-9ebd-7b46980262d0	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdbf2-5c32-4477-a9ce-52db880f64a7	a1bcdb95-c0d5-4165-b428-72b3cef1906d	Arroz	2.000	2.000	2.000	kg	1.0000	500.0000	1000.00	0.00	100.00	0	2026-05-09 11:12:40	2026-05-09 11:12:40
a1bcdbf3-04bc-4236-bd06-4772788f80c4	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdbf2-5c32-4477-a9ce-52db880f64a7	a1bcdb96-25b7-43e9-9b8a-3dc720dd2ed4	Camarão	1.500	2.000	1.500	kg	1.3333	3000.0000	4500.00	25.00	75.00	1	2026-05-09 11:12:40	2026-05-09 11:12:40
a1bcdbf3-1156-401e-a0b6-4b33455eec33	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdbf2-5c32-4477-a9ce-52db880f64a7	a1bcdb96-274d-4727-9ee3-61d6cfe4b0ed	Cebola	0.300	0.400	0.300	kg	1.3333	200.0000	60.00	25.00	75.00	2	2026-05-09 11:12:40	2026-05-09 11:12:40
a1bcdbf3-1c8f-446b-bf0a-a4d8b2cd7a96	a1bcdb68-b295-471d-8507-fff8a34af870	a1bcdbf2-5c32-4477-a9ce-52db880f64a7	a1bcdb96-28fe-4924-8980-0ed88499bfb9	Alho	0.050	0.080	0.050	kg	1.6000	800.0000	40.00	37.50	62.50	3	2026-05-09 11:12:40	2026-05-09 11:12:40
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: cash_boxes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cash_boxes (id, company_id, created_by, date, amount, transaction_type, description, responsible, reference_id, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: companies; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.companies (id, name, slug, nif, email, phone, logo, plan, status, subscription_ends_at, trial_ends_at, settings, created_at, updated_at, deleted_at, is_active, plan_name, plan_item_limit, address) FROM stdin;
a1bcdb68-b295-471d-8507-fff8a34af870	M2J Tecnologias	m2j-tecnologias	5417650034	teste@bom.com	923456789	\N	cobre	active	\N	\N	\N	2026-05-09 11:11:09	2026-05-09 14:34:53	\N	t	basic	50	Luanda, Angola
\.


--
-- Data for Name: company_subscriptions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.company_subscriptions (id, company_id, plan_name, amount, currency, status, starts_at, ends_at, payment_method, invoice_number, notes, created_at, updated_at) FROM stdin;
a1bd26b0-b77c-4117-b2f9-6c6d36c0c316	a1bcdb68-b295-471d-8507-fff8a34af870	basic	25000.00	AOA	active	2026-05-09 11:11:09	2026-06-09 11:11:09	Transferência/Manual	INV-B5QJMU	Faturação retroativa (ativação inicial)	2026-05-09 14:41:40	2026-05-09 14:41:40
\.


--
-- Data for Name: departments; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.departments (id, company_id, name, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: internal_request_items; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.internal_request_items (id, company_id, internal_request_id, product_id, quantity_requested, quantity_approved, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: internal_requests; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.internal_requests (id, company_id, requested_by, approved_by, department, status, notes, approved_at, delivered_at, created_at, updated_at, deleted_at, area_id) FROM stdin;
\.


--
-- Data for Name: invoice_items; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.invoice_items (id, company_id, invoice_id, product_name, quantity, unit, unit_price, total_price, created_at, updated_at, category, expiration_date, minimum_stock, batch_code) FROM stdin;
a1bd396d-06ab-4dfe-b93a-b7828b2735e2	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	Coca-cola em Lata	72.000	Un	480.00	34560.00	2026-05-09 15:34:03	2026-05-09 15:34:03	Cozinha	2026-04-29	48.000	\N
a1bd396d-1aeb-4914-b85d-c858181ba84e	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	Fanta em Lata	48.000	Un	480.00	23040.00	2026-05-09 15:34:03	2026-05-09 15:34:03	Cozinha	2026-04-29	24.000	\N
a1bd396d-212d-407e-bbc6-146116ebb509	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	Barril de Fino cuca	3.000	Un	36000.00	108000.00	2026-05-09 15:34:03	2026-05-09 15:34:03	Cozinha	2026-04-29	2.000	\N
\.


--
-- Data for Name: invoices; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.invoices (id, company_id, supplier_id, invoice_number, issue_date, purchase_date, total_amount, status, notes, created_by, created_at, updated_at) FROM stdin;
a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd390e-ed30-4e45-aa93-71c9206d80a5	FT 02/2026	2026-05-09	2026-05-09	165600.00	FINALIZED	\N	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09 15:34:03	2026-05-09 15:34:11
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: loss_controls; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.loss_controls (id, company_id, user_id, product_id, quantity, unit_cost, total_loss_value, reason, notes, date_occurrence, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: lots; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.lots (id, company_id, invoice_id, product_id, internal_code, initial_quantity, current_quantity, unit_cost, expiration_date, created_at, updated_at, area_id) FROM stdin;
a1bd396d-0e48-4707-8a97-26ad75dfe96e	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	a1bd396d-0c09-4758-b9c4-9719baebf272	LOTE-20260509-B5F8B7	72.000	72.000	480.00	2026-04-29	2026-05-09 15:34:03	2026-05-09 15:34:03	\N
a1bd396d-1e08-4f00-bafc-1ef18ab81d80	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	a1bd396d-1cfb-43cf-9260-ab90fd00910e	LOTE-20260509-B6999D	48.000	48.000	480.00	2026-04-29	2026-05-09 15:34:03	2026-05-09 15:34:03	\N
a1bd396d-24bf-445c-93a5-25bcff67a5b2	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396c-fe1f-40b8-a6cc-35ccc2ab62d2	a1bd396d-2353-4566-8919-ec3f4635952f	LOTE-20260509-B6DBF6	3.000	3.000	36000.00	2026-04-29	2026-05-09 15:34:03	2026-05-09 15:34:03	\N
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_companies_table	1
2	0001_01_01_000000_create_users_table	1
3	0001_01_01_000001_create_cache_table	1
4	0001_01_01_000002_create_jobs_table	1
5	2026_03_27_130330_create_inventory_structure	1
6	2026_04_01_142522_add_tenant_id_to_core_tables	1
7	2026_04_01_161521_create_suppliers_and_supplier_histories_tables	1
8	2026_04_01_173206_add_supplier_id_to_invoices_table	1
9	2026_04_01_173647_create_invoice_items_table	1
10	2026_04_01_180053_make_supplier_name_nullable_in_invoices_table	1
11	2026_04_02_073500_make_document_number_nullable_in_invoices_table	1
12	2026_04_02_073727_make_document_number_nullable_in_invoices_table	1
13	2026_04_02_140615_add_plan_fields_to_tenants_table	1
14	2026_04_02_141000_update_invoices_table_structure	1
15	2026_04_02_141500_add_role_to_users_table	1
16	2026_04_02_150000_add_unit_price_to_products_table	1
17	2026_04_02_150100_add_category_to_products_table	1
18	2026_04_06_100000_create_balances_table	1
19	2026_04_06_100100_create_cash_boxes_table	1
20	2026_04_06_100200_create_financial_transactions_table	1
21	2026_04_29_080936_consolidate_financial_structure_v2	1
22	2026_04_29_081603_convert_invoices_to_uuid	1
23	2026_04_29_082028_convert_suppliers_to_uuid	1
24	2026_04_29_090355_add_missing_fields_to_invoice_items	1
25	2026_04_29_092134_create_internal_requests_tables	1
26	2026_04_30_125306_enrich_balance_transactions_v2	1
27	2026_04_30_135951_add_performance_indexes_to_balance_transactions	1
28	2026_04_30_140000_add_super_admin_role_and_nullable_company	1
29	2026_04_30_140100_create_departments_table	1
30	2026_05_04_000001_recreate_balances_table	1
31	2026_05_04_000002_alter_balances_table_to_match_spec	1
32	2026_05_04_130439_recreate_cash_boxes_table_for_transactions	1
33	2026_05_05_150000_add_missing_columns_to_balances_table	1
34	2026_05_05_160000_add_voucher_file_to_balances_table	1
35	2026_05_06_113802_enhance_movements_table_with_additional_fields	1
36	2026_05_06_121409_create_audits_table	1
37	2026_05_07_090004_add_indexes_for_admin_dashboard_performance	1
38	2026_05_08_145910_create_areas_table	1
39	2026_05_08_145912_create_profiles_table	1
40	2026_05_08_145914_add_profile_fields_to_users_table	1
41	2026_05_08_152531_update_users_table_for_user_management	1
42	2026_05_08_153833_add_area_id_to_movements_table	1
43	2026_05_08_153854_add_area_id_to_internal_requests_table	1
44	2026_05_08_154520_add_code_to_areas_table	1
45	2026_05_08_155259_make_department_nullable_in_internal_requests	1
46	2026_05_08_155737_add_company_id_to_internal_request_items_table	1
47	2026_05_08_160940_create_purchase_requests_table	1
48	2026_05_08_161015_create_purchase_request_items_table	1
49	2026_05_08_161038_create_purchase_plans_table	1
50	2026_05_09_074521_add_super_admin_fields_to_companies_table	2
51	2026_05_09_104844_create_bill_of_materials_table	3
52	2026_05_09_104917_create_bom_items_table	3
53	2026_05_09_120000_add_area_id_to_lots_table	4
54	2026_05_09_120100_create_area_inventories_table	4
55	2026_05_09_130000_create_vitrine_inventories_table	5
56	2026_05_09_130100_create_sales_mirrors_table	5
57	2026_05_09_143000_add_product_id_to_bill_of_materials_table	5
58	2026_05_09_133041_create_shift_inventories_table	6
59	2026_05_09_145000_add_import_fields_to_sales_mirrors_table	7
60	2026_05_09_150800_add_area_id_to_sales_mirrors_table	8
61	2026_05_09_143740_create_company_subscriptions_table	9
62	2026_05_09_152318_create_loss_controls_table	10
\.


--
-- Data for Name: movements; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.movements (id, company_id, product_id, lot_id, type, quantity, balance_after, reference, user_id, created_at, updated_at, unit_price, total, area, approved_by, notes, area_id) FROM stdin;
a1bd396d-16ac-4c49-b664-27401f6cf83a	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396d-0c09-4758-b9c4-9719baebf272	a1bd396d-0e48-4707-8a97-26ad75dfe96e	entrada	72.000	72.000	Fatura: FT 02/2026	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09 15:34:03	2026-05-09 15:34:03	480.00	34560.00	\N	\N	\N	\N
a1bd396d-1fd9-4079-b8ab-e469344e22ef	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396d-1cfb-43cf-9260-ab90fd00910e	a1bd396d-1e08-4f00-bafc-1ef18ab81d80	entrada	48.000	48.000	Fatura: FT 02/2026	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09 15:34:03	2026-05-09 15:34:03	480.00	23040.00	\N	\N	\N	\N
a1bd396d-272a-45a9-a7a9-ddf7db069ae3	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd396d-2353-4566-8919-ec3f4635952f	a1bd396d-24bf-445c-93a5-25bcff67a5b2	entrada	3.000	3.000	Fatura: FT 02/2026	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09 15:34:03	2026-05-09 15:34:03	36000.00	108000.00	\N	\N	\N	\N
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.products (id, company_id, name, category, barcode, unit, unit_price, min_stock, is_active, created_at, updated_at) FROM stdin;
a1bcdb95-c0d5-4165-b428-72b3cef1906d	a1bcdb68-b295-471d-8507-fff8a34af870	Arroz	Ingredientes	\N	kg	500.00	0.000	t	2026-05-09 11:11:39	2026-05-09 11:11:39
a1bcdb96-25b7-43e9-9b8a-3dc720dd2ed4	a1bcdb68-b295-471d-8507-fff8a34af870	Camarão	Ingredientes	\N	kg	3000.00	0.000	t	2026-05-09 11:11:39	2026-05-09 11:11:39
a1bcdb96-274d-4727-9ee3-61d6cfe4b0ed	a1bcdb68-b295-471d-8507-fff8a34af870	Cebola	Ingredientes	\N	kg	200.00	0.000	t	2026-05-09 11:11:39	2026-05-09 11:11:39
a1bcdb96-28fe-4924-8980-0ed88499bfb9	a1bcdb68-b295-471d-8507-fff8a34af870	Alho	Ingredientes	\N	kg	800.00	0.000	t	2026-05-09 11:11:39	2026-05-09 11:11:39
a1bd396d-0c09-4758-b9c4-9719baebf272	a1bcdb68-b295-471d-8507-fff8a34af870	Coca-cola em Lata	Cozinha	\N	Un	480.00	48.000	t	2026-05-09 15:34:03	2026-05-09 15:34:03
a1bd396d-1cfb-43cf-9260-ab90fd00910e	a1bcdb68-b295-471d-8507-fff8a34af870	Fanta em Lata	Cozinha	\N	Un	480.00	24.000	t	2026-05-09 15:34:03	2026-05-09 15:34:03
a1bd396d-2353-4566-8919-ec3f4635952f	a1bcdb68-b295-471d-8507-fff8a34af870	Barril de Fino cuca	Cozinha	\N	Un	36000.00	2.000	t	2026-05-09 15:34:03	2026-05-09 15:34:03
\.


--
-- Data for Name: profiles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.profiles (id, company_id, created_by, name, role, description, permissions, is_active, created_at, updated_at, deleted_at) FROM stdin;
a1bd30ec-eb6a-4575-bdb1-30ac048869f4	a1bcdb68-b295-471d-8507-fff8a34af870	a1bb5716-b622-43b6-b265-9db16915fb88	Gestor M2J	gestor	Acesso total de gestão para a M2J Tecnologias	["criar_produtos","editar_produtos","eliminar_produtos","gerir_stock","aprovar_requisicoes","gerir_saldos","gerar_relatorios","gerir_utilizadores","configurar_sistema","visualizar_dashboard","exportar_dados","gerir_perfis","gerir_areas"]	t	2026-05-09 15:10:17	2026-05-09 15:10:17	\N
\.


--
-- Data for Name: purchase_plan_requests; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.purchase_plan_requests (id, purchase_plan_id, purchase_request_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: purchase_plans; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.purchase_plans (id, company_id, manager_id, status, valor_total_plano, data_prevista, observacoes, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: purchase_request_items; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.purchase_request_items (id, company_id, purchase_request_id, product_id, quantity, last_price, subtotal_estimado, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: purchase_requests; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.purchase_requests (id, company_id, area_id, user_id, status, total_estimado, observacoes, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: sales_mirrors; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sales_mirrors (id, company_id, product_id, sale_date, quantity_sold, amount, user_id, notes, created_at, updated_at, deleted_at, product_name_raw, bom_matched, import_source, area_id) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: shift_inventories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.shift_inventories (id, company_id, user_id, area_id, shift_name, shift_date, responsible, status, total_sales_amount, total_deviation_amount, notes, validated_by, validated_at, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: supplier_histories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.supplier_histories (id, company_id, supplier_id, action, details, user_id, created_at, updated_at) FROM stdin;
a1bd390e-f90f-4ef4-bd01-0639a5194317	a1bcdb68-b295-471d-8507-fff8a34af870	a1bd390e-ed30-4e45-aa93-71c9206d80a5	Cadastro inicial	Fornecedor criado no sistema.	a1bb5716-b622-43b6-b265-9db16915fb88	2026-05-09 15:33:01	2026-05-09 15:33:01
\.


--
-- Data for Name: suppliers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.suppliers (id, company_id, company_name, nif, email, phone, address, bank_name, agency, account, account_digit, is_active, notes, created_at, updated_at, deleted_at) FROM stdin;
a1bd390e-ed30-4e45-aa93-71c9206d80a5	a1bcdb68-b295-471d-8507-fff8a34af870	Ponto Alvo	5417650034	geral@pontoalvo.ao	926 995 651	Projeto Nova Vida, Rua 181, casa 6028	BCI	0005.0000.0662.0558.1011.5	923.654.978	21	t	\N	2026-05-09 15:33:01	2026-05-09 15:33:01	\N
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, company_id, name, email, email_verified_at, password, role, remember_token, created_at, updated_at, profile_id, area_id, phone, "position", department, permissions, is_active, avatar) FROM stdin;
a1bcdb6a-2a57-4749-9e72-0bae8ba3f45d	a1bcdb68-b295-471d-8507-fff8a34af870	Admin Teste BOM	admin@bom.com	\N	$2y$12$5ytCZbj/Z0/jmXnU4FLJ0.RvGS3y6sCsYl.jKhXePIIQTH6QiMruu	admin	\N	2026-05-09 11:11:10	2026-05-09 11:11:10	\N	\N	\N	\N	\N	\N	t	\N
a1bb5716-b622-43b6-b265-9db16915fb88	a1bcdb68-b295-471d-8507-fff8a34af870	Olimpio Kalueto	olimpiokalueto@gmail.com	\N	$2y$12$k8S/J.P4/vjeOMJj4ybbpOBAokr4UjM3P6f1mnrWhybvQuQ4a6dY2	manager	\N	2026-05-08 17:05:20	2026-05-09 15:12:01	a1bd30ec-eb6a-4575-bdb1-30ac048869f4	a1bd2c47-605a-44a1-bc45-640b6fa38a16	926 995 651	Gestor Geral	Administração	[]	t	\N
\.


--
-- Data for Name: vitrine_inventories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vitrine_inventories (id, company_id, area_id, product_id, quantity, unit, average_cost, sale_price, sales_count, total_sales_amount, last_sale_at, created_at, updated_at) FROM stdin;
\.


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 62, true);


--
-- Name: vitrine_inventories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vitrine_inventories_id_seq', 1, false);


--
-- Name: area_inventories area_inventories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.area_inventories
    ADD CONSTRAINT area_inventories_pkey PRIMARY KEY (id);


--
-- Name: areas areas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.areas
    ADD CONSTRAINT areas_pkey PRIMARY KEY (id);


--
-- Name: audits audits_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.audits
    ADD CONSTRAINT audits_pkey PRIMARY KEY (id);


--
-- Name: balance_transactions balance_transactions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balance_transactions
    ADD CONSTRAINT balance_transactions_pkey PRIMARY KEY (id);


--
-- Name: balances balances_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balances
    ADD CONSTRAINT balances_pkey PRIMARY KEY (id);


--
-- Name: bill_of_materials bill_of_materials_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bill_of_materials
    ADD CONSTRAINT bill_of_materials_pkey PRIMARY KEY (id);


--
-- Name: bom_items bom_items_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bom_items
    ADD CONSTRAINT bom_items_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: cash_boxes cash_boxes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cash_boxes
    ADD CONSTRAINT cash_boxes_pkey PRIMARY KEY (id);


--
-- Name: companies companies_nif_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_nif_unique UNIQUE (nif);


--
-- Name: companies companies_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_pkey PRIMARY KEY (id);


--
-- Name: companies companies_slug_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_slug_unique UNIQUE (slug);


--
-- Name: company_subscriptions company_subscriptions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.company_subscriptions
    ADD CONSTRAINT company_subscriptions_pkey PRIMARY KEY (id);


--
-- Name: departments departments_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: internal_request_items internal_request_items_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_request_items
    ADD CONSTRAINT internal_request_items_pkey PRIMARY KEY (id);


--
-- Name: internal_requests internal_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_requests
    ADD CONSTRAINT internal_requests_pkey PRIMARY KEY (id);


--
-- Name: invoice_items invoice_items_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoice_items
    ADD CONSTRAINT invoice_items_pkey PRIMARY KEY (id);


--
-- Name: invoices invoices_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoices
    ADD CONSTRAINT invoices_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: loss_controls loss_controls_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.loss_controls
    ADD CONSTRAINT loss_controls_pkey PRIMARY KEY (id);


--
-- Name: lots lots_internal_code_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lots
    ADD CONSTRAINT lots_internal_code_unique UNIQUE (internal_code);


--
-- Name: lots lots_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lots
    ADD CONSTRAINT lots_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: movements movements_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movements
    ADD CONSTRAINT movements_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: purchase_plan_requests plan_request_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plan_requests
    ADD CONSTRAINT plan_request_unique UNIQUE (purchase_plan_id, purchase_request_id);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- Name: profiles profiles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.profiles
    ADD CONSTRAINT profiles_pkey PRIMARY KEY (id);


--
-- Name: purchase_plan_requests purchase_plan_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plan_requests
    ADD CONSTRAINT purchase_plan_requests_pkey PRIMARY KEY (id);


--
-- Name: purchase_plans purchase_plans_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plans
    ADD CONSTRAINT purchase_plans_pkey PRIMARY KEY (id);


--
-- Name: purchase_request_items purchase_request_items_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_request_items
    ADD CONSTRAINT purchase_request_items_pkey PRIMARY KEY (id);


--
-- Name: purchase_requests purchase_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_requests
    ADD CONSTRAINT purchase_requests_pkey PRIMARY KEY (id);


--
-- Name: sales_mirrors sales_mirrors_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sales_mirrors
    ADD CONSTRAINT sales_mirrors_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: shift_inventories shift_inventories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.shift_inventories
    ADD CONSTRAINT shift_inventories_pkey PRIMARY KEY (id);


--
-- Name: supplier_histories supplier_histories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.supplier_histories
    ADD CONSTRAINT supplier_histories_pkey PRIMARY KEY (id);


--
-- Name: suppliers suppliers_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_pkey PRIMARY KEY (id);


--
-- Name: area_inventories uq_area_product; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.area_inventories
    ADD CONSTRAINT uq_area_product UNIQUE (area_id, product_id);


--
-- Name: users users_email_company_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_company_id_unique UNIQUE (email, company_id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: vitrine_inventories vitrine_inventories_company_id_area_id_product_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories
    ADD CONSTRAINT vitrine_inventories_company_id_area_id_product_id_unique UNIQUE (company_id, area_id, product_id);


--
-- Name: vitrine_inventories vitrine_inventories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories
    ADD CONSTRAINT vitrine_inventories_pkey PRIMARY KEY (id);


--
-- Name: area_inventories_company_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX area_inventories_company_id_index ON public.area_inventories USING btree (company_id);


--
-- Name: areas_code_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX areas_code_index ON public.areas USING btree (code);


--
-- Name: areas_company_id_is_active_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX areas_company_id_is_active_index ON public.areas USING btree (company_id, is_active);


--
-- Name: audits_action_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_action_index ON public.audits USING btree (action);


--
-- Name: audits_actor_id_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_actor_id_created_at_index ON public.audits USING btree (actor_id, created_at);


--
-- Name: audits_auditable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_auditable_id_index ON public.audits USING btree (auditable_id);


--
-- Name: audits_auditable_type_auditable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_auditable_type_auditable_id_index ON public.audits USING btree (auditable_type, auditable_id);


--
-- Name: audits_auditable_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_auditable_type_index ON public.audits USING btree (auditable_type);


--
-- Name: audits_company_id_action_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_company_id_action_index ON public.audits USING btree (company_id, action);


--
-- Name: audits_company_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX audits_company_id_index ON public.audits USING btree (company_id);


--
-- Name: balance_transactions_category_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_category_index ON public.balance_transactions USING btree (category);


--
-- Name: balance_transactions_company_id_invoice_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_company_id_invoice_id_index ON public.balance_transactions USING btree (company_id, invoice_id);


--
-- Name: balance_transactions_company_id_source_type_source_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_company_id_source_type_source_id_index ON public.balance_transactions USING btree (company_id, source_type, source_id);


--
-- Name: balance_transactions_reference_type_reference_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_reference_type_reference_id_index ON public.balance_transactions USING btree (reference_type, reference_id);


--
-- Name: balance_transactions_source_type_source_id_approval_status_inde; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_source_type_source_id_approval_status_inde ON public.balance_transactions USING btree (source_type, source_id, approval_status);


--
-- Name: balance_transactions_transaction_date_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balance_transactions_transaction_date_index ON public.balance_transactions USING btree (transaction_date);


--
-- Name: balances_company_id_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balances_company_id_created_at_index ON public.balances USING btree (company_id, created_at);


--
-- Name: balances_company_id_date_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX balances_company_id_date_index ON public.balances USING btree (company_id, date);


--
-- Name: bill_of_materials_company_id_area_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bill_of_materials_company_id_area_id_index ON public.bill_of_materials USING btree (company_id, area_id);


--
-- Name: bill_of_materials_company_id_category_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bill_of_materials_company_id_category_index ON public.bill_of_materials USING btree (company_id, category);


--
-- Name: bill_of_materials_company_id_is_active_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bill_of_materials_company_id_is_active_index ON public.bill_of_materials USING btree (company_id, is_active);


--
-- Name: bill_of_materials_company_id_product_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bill_of_materials_company_id_product_id_index ON public.bill_of_materials USING btree (company_id, product_id);


--
-- Name: bom_items_bom_id_sort_order_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bom_items_bom_id_sort_order_index ON public.bom_items USING btree (bom_id, sort_order);


--
-- Name: bom_items_company_id_product_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bom_items_company_id_product_id_index ON public.bom_items USING btree (company_id, product_id);


--
-- Name: bom_items_product_name_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX bom_items_product_name_index ON public.bom_items USING btree (product_name);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: cash_boxes_company_id_date_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cash_boxes_company_id_date_index ON public.cash_boxes USING btree (company_id, date);


--
-- Name: cash_boxes_company_id_transaction_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cash_boxes_company_id_transaction_type_index ON public.cash_boxes USING btree (company_id, transaction_type);


--
-- Name: companies_deleted_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX companies_deleted_at_index ON public.companies USING btree (deleted_at);


--
-- Name: departments_company_id_name_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX departments_company_id_name_index ON public.departments USING btree (company_id, name);


--
-- Name: idx_area_quantity; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_area_quantity ON public.area_inventories USING btree (area_id, quantity);


--
-- Name: idx_company_date_status; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_company_date_status ON public.balance_transactions USING btree (company_id, transaction_date, approval_status);


--
-- Name: idx_creator_date; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_creator_date ON public.balance_transactions USING btree (created_by, transaction_date);


--
-- Name: idx_locked_company; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_locked_company ON public.balance_transactions USING btree (is_locked, company_id);


--
-- Name: idx_lots_area_product; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_lots_area_product ON public.lots USING btree (area_id, product_id);


--
-- Name: idx_type_category_company; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_type_category_company ON public.balance_transactions USING btree (type, category, company_id);


--
-- Name: internal_requests_company_id_area_id_status_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX internal_requests_company_id_area_id_status_index ON public.internal_requests USING btree (company_id, area_id, status);


--
-- Name: invoice_items_category_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX invoice_items_category_index ON public.invoice_items USING btree (category);


--
-- Name: invoices_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX invoices_created_at_index ON public.invoices USING btree (created_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: loss_controls_company_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX loss_controls_company_id_index ON public.loss_controls USING btree (company_id);


--
-- Name: movements_area_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_area_index ON public.movements USING btree (area);


--
-- Name: movements_company_id_area_id_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_company_id_area_id_created_at_index ON public.movements USING btree (company_id, area_id, created_at);


--
-- Name: movements_company_id_type_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_company_id_type_created_at_index ON public.movements USING btree (company_id, type, created_at);


--
-- Name: movements_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_created_at_index ON public.movements USING btree (created_at);


--
-- Name: movements_product_id_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_product_id_created_at_index ON public.movements USING btree (product_id, created_at);


--
-- Name: movements_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX movements_type_index ON public.movements USING btree (type);


--
-- Name: profiles_company_id_is_active_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX profiles_company_id_is_active_index ON public.profiles USING btree (company_id, is_active);


--
-- Name: purchase_plans_company_id_status_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_plans_company_id_status_created_at_index ON public.purchase_plans USING btree (company_id, status, created_at);


--
-- Name: purchase_plans_manager_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_plans_manager_id_index ON public.purchase_plans USING btree (manager_id);


--
-- Name: purchase_request_items_company_id_purchase_request_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_request_items_company_id_purchase_request_id_index ON public.purchase_request_items USING btree (company_id, purchase_request_id);


--
-- Name: purchase_request_items_product_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_request_items_product_id_index ON public.purchase_request_items USING btree (product_id);


--
-- Name: purchase_requests_area_id_status_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_requests_area_id_status_index ON public.purchase_requests USING btree (area_id, status);


--
-- Name: purchase_requests_company_id_status_created_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX purchase_requests_company_id_status_created_at_index ON public.purchase_requests USING btree (company_id, status, created_at);


--
-- Name: sales_mirrors_area_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sales_mirrors_area_id_index ON public.sales_mirrors USING btree (area_id);


--
-- Name: sales_mirrors_company_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sales_mirrors_company_id_index ON public.sales_mirrors USING btree (company_id);


--
-- Name: sales_mirrors_product_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sales_mirrors_product_id_index ON public.sales_mirrors USING btree (product_id);


--
-- Name: sales_mirrors_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sales_mirrors_user_id_index ON public.sales_mirrors USING btree (user_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: shift_inventories_company_id_shift_date_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX shift_inventories_company_id_shift_date_index ON public.shift_inventories USING btree (company_id, shift_date);


--
-- Name: shift_inventories_company_id_status_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX shift_inventories_company_id_status_index ON public.shift_inventories USING btree (company_id, status);


--
-- Name: vitrine_inventories_company_id_area_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX vitrine_inventories_company_id_area_id_index ON public.vitrine_inventories USING btree (company_id, area_id);


--
-- Name: area_inventories area_inventories_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.area_inventories
    ADD CONSTRAINT area_inventories_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE CASCADE;


--
-- Name: area_inventories area_inventories_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.area_inventories
    ADD CONSTRAINT area_inventories_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: area_inventories area_inventories_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.area_inventories
    ADD CONSTRAINT area_inventories_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: areas areas_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.areas
    ADD CONSTRAINT areas_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: areas areas_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.areas
    ADD CONSTRAINT areas_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: audits audits_actor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.audits
    ADD CONSTRAINT audits_actor_id_foreign FOREIGN KEY (actor_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: audits audits_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.audits
    ADD CONSTRAINT audits_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: balance_transactions balance_transactions_approved_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balance_transactions
    ADD CONSTRAINT balance_transactions_approved_by_foreign FOREIGN KEY (approved_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: balance_transactions balance_transactions_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balance_transactions
    ADD CONSTRAINT balance_transactions_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: balances balances_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balances
    ADD CONSTRAINT balances_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: balances balances_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.balances
    ADD CONSTRAINT balances_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: bill_of_materials bill_of_materials_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bill_of_materials
    ADD CONSTRAINT bill_of_materials_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: bill_of_materials bill_of_materials_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bill_of_materials
    ADD CONSTRAINT bill_of_materials_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: bill_of_materials bill_of_materials_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bill_of_materials
    ADD CONSTRAINT bill_of_materials_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: bill_of_materials bill_of_materials_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bill_of_materials
    ADD CONSTRAINT bill_of_materials_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: bom_items bom_items_bom_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bom_items
    ADD CONSTRAINT bom_items_bom_id_foreign FOREIGN KEY (bom_id) REFERENCES public.bill_of_materials(id) ON DELETE CASCADE;


--
-- Name: bom_items bom_items_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bom_items
    ADD CONSTRAINT bom_items_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: bom_items bom_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bom_items
    ADD CONSTRAINT bom_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: cash_boxes cash_boxes_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cash_boxes
    ADD CONSTRAINT cash_boxes_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: cash_boxes cash_boxes_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cash_boxes
    ADD CONSTRAINT cash_boxes_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: company_subscriptions company_subscriptions_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.company_subscriptions
    ADD CONSTRAINT company_subscriptions_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: departments departments_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.departments
    ADD CONSTRAINT departments_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: internal_request_items internal_request_items_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_request_items
    ADD CONSTRAINT internal_request_items_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: internal_request_items internal_request_items_internal_request_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_request_items
    ADD CONSTRAINT internal_request_items_internal_request_id_foreign FOREIGN KEY (internal_request_id) REFERENCES public.internal_requests(id) ON DELETE CASCADE;


--
-- Name: internal_request_items internal_request_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_request_items
    ADD CONSTRAINT internal_request_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: internal_requests internal_requests_approved_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_requests
    ADD CONSTRAINT internal_requests_approved_by_foreign FOREIGN KEY (approved_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: internal_requests internal_requests_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_requests
    ADD CONSTRAINT internal_requests_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: internal_requests internal_requests_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_requests
    ADD CONSTRAINT internal_requests_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: internal_requests internal_requests_requested_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.internal_requests
    ADD CONSTRAINT internal_requests_requested_by_foreign FOREIGN KEY (requested_by) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: invoice_items invoice_items_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoice_items
    ADD CONSTRAINT invoice_items_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.invoices(id) ON DELETE CASCADE;


--
-- Name: invoices invoices_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.invoices
    ADD CONSTRAINT invoices_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: loss_controls loss_controls_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.loss_controls
    ADD CONSTRAINT loss_controls_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: loss_controls loss_controls_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.loss_controls
    ADD CONSTRAINT loss_controls_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id);


--
-- Name: loss_controls loss_controls_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.loss_controls
    ADD CONSTRAINT loss_controls_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: lots lots_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lots
    ADD CONSTRAINT lots_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: lots lots_invoice_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lots
    ADD CONSTRAINT lots_invoice_id_foreign FOREIGN KEY (invoice_id) REFERENCES public.invoices(id) ON DELETE CASCADE;


--
-- Name: lots lots_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.lots
    ADD CONSTRAINT lots_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: movements movements_approved_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movements
    ADD CONSTRAINT movements_approved_by_foreign FOREIGN KEY (approved_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: movements movements_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movements
    ADD CONSTRAINT movements_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: movements movements_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.movements
    ADD CONSTRAINT movements_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: products products_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: profiles profiles_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.profiles
    ADD CONSTRAINT profiles_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: profiles profiles_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.profiles
    ADD CONSTRAINT profiles_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: purchase_plan_requests purchase_plan_requests_purchase_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plan_requests
    ADD CONSTRAINT purchase_plan_requests_purchase_plan_id_foreign FOREIGN KEY (purchase_plan_id) REFERENCES public.purchase_plans(id) ON DELETE CASCADE;


--
-- Name: purchase_plan_requests purchase_plan_requests_purchase_request_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plan_requests
    ADD CONSTRAINT purchase_plan_requests_purchase_request_id_foreign FOREIGN KEY (purchase_request_id) REFERENCES public.purchase_requests(id) ON DELETE CASCADE;


--
-- Name: purchase_plans purchase_plans_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plans
    ADD CONSTRAINT purchase_plans_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: purchase_plans purchase_plans_manager_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_plans
    ADD CONSTRAINT purchase_plans_manager_id_foreign FOREIGN KEY (manager_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: purchase_request_items purchase_request_items_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_request_items
    ADD CONSTRAINT purchase_request_items_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: purchase_request_items purchase_request_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_request_items
    ADD CONSTRAINT purchase_request_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: purchase_request_items purchase_request_items_purchase_request_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_request_items
    ADD CONSTRAINT purchase_request_items_purchase_request_id_foreign FOREIGN KEY (purchase_request_id) REFERENCES public.purchase_requests(id) ON DELETE CASCADE;


--
-- Name: purchase_requests purchase_requests_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_requests
    ADD CONSTRAINT purchase_requests_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE CASCADE;


--
-- Name: purchase_requests purchase_requests_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_requests
    ADD CONSTRAINT purchase_requests_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: purchase_requests purchase_requests_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.purchase_requests
    ADD CONSTRAINT purchase_requests_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: sales_mirrors sales_mirrors_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sales_mirrors
    ADD CONSTRAINT sales_mirrors_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: sales_mirrors sales_mirrors_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sales_mirrors
    ADD CONSTRAINT sales_mirrors_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: sales_mirrors sales_mirrors_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sales_mirrors
    ADD CONSTRAINT sales_mirrors_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: sales_mirrors sales_mirrors_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sales_mirrors
    ADD CONSTRAINT sales_mirrors_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: shift_inventories shift_inventories_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.shift_inventories
    ADD CONSTRAINT shift_inventories_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id);


--
-- Name: shift_inventories shift_inventories_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.shift_inventories
    ADD CONSTRAINT shift_inventories_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: shift_inventories shift_inventories_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.shift_inventories
    ADD CONSTRAINT shift_inventories_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: shift_inventories shift_inventories_validated_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.shift_inventories
    ADD CONSTRAINT shift_inventories_validated_by_foreign FOREIGN KEY (validated_by) REFERENCES public.users(id);


--
-- Name: supplier_histories supplier_histories_supplier_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.supplier_histories
    ADD CONSTRAINT supplier_histories_supplier_id_foreign FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id) ON DELETE CASCADE;


--
-- Name: suppliers suppliers_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: users users_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE SET NULL;


--
-- Name: users users_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: users users_profile_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_profile_id_foreign FOREIGN KEY (profile_id) REFERENCES public.profiles(id) ON DELETE SET NULL;


--
-- Name: vitrine_inventories vitrine_inventories_area_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories
    ADD CONSTRAINT vitrine_inventories_area_id_foreign FOREIGN KEY (area_id) REFERENCES public.areas(id) ON DELETE CASCADE;


--
-- Name: vitrine_inventories vitrine_inventories_company_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories
    ADD CONSTRAINT vitrine_inventories_company_id_foreign FOREIGN KEY (company_id) REFERENCES public.companies(id) ON DELETE CASCADE;


--
-- Name: vitrine_inventories vitrine_inventories_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vitrine_inventories
    ADD CONSTRAINT vitrine_inventories_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict iOYhOp2CcNjENGWG3OJsxMDQtK2IdDVaYD6LTTTdalIpbD0sIxk2DYPabTjnXUt

