--
-- PostgreSQL database dump
--

\restrict Xidnje9UnUbHmdNN4Yd13ezNmdYpq3ecenG7vkatgCeQVn6DcwOlLQAwcYglTbn

-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

-- Started on 2026-12-11 03:59:53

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

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 249 (class 1259 OID 20433)
-- Name: actividades_grupales; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.actividades_grupales (
    id bigint NOT NULL,
    psicologo_id bigint NOT NULL,
    tipo_actividad character varying(30) NOT NULL,
    titulo character varying(150) NOT NULL,
    carrera character varying(120),
    ciclo character varying(20),
    fecha date NOT NULL,
    modalidad character varying(20) DEFAULT 'presencial'::character varying NOT NULL,
    enlace_virtual character varying(255),
    cantidad_asistentes integer DEFAULT 0 NOT NULL,
    descripcion text,
    resultado_observado text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.actividades_grupales OWNER TO postgres;

--
-- TOC entry 248 (class 1259 OID 20432)
-- Name: actividades_grupales_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.actividades_grupales_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.actividades_grupales_id_seq OWNER TO postgres;

--
-- TOC entry 5260 (class 0 OID 0)
-- Dependencies: 248
-- Name: actividades_grupales_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.actividades_grupales_id_seq OWNED BY public.actividades_grupales.id;


--
-- TOC entry 255 (class 1259 OID 20499)
-- Name: auditoria_eventos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.auditoria_eventos (
    id bigint NOT NULL,
    user_id bigint,
    accion character varying(80) NOT NULL,
    entidad character varying(50) NOT NULL,
    entidad_id bigint,
    detalle text,
    ip_address character varying(45),
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.auditoria_eventos OWNER TO postgres;

--
-- TOC entry 254 (class 1259 OID 20498)
-- Name: auditoria_eventos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.auditoria_eventos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.auditoria_eventos_id_seq OWNER TO postgres;

--
-- TOC entry 5261 (class 0 OID 0)
-- Dependencies: 254
-- Name: auditoria_eventos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.auditoria_eventos_id_seq OWNED BY public.auditoria_eventos.id;


--
-- TOC entry 225 (class 1259 OID 20161)
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- TOC entry 226 (class 1259 OID 20172)
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- TOC entry 243 (class 1259 OID 20337)
-- Name: citas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.citas (
    id bigint NOT NULL,
    paciente_id bigint NOT NULL,
    psicologo_id bigint NOT NULL,
    fecha date NOT NULL,
    hora_inicio time(0) without time zone NOT NULL,
    hora_fin time(0) without time zone NOT NULL,
    modalidad character varying(20) DEFAULT 'presencial'::character varying NOT NULL,
    enlace_virtual character varying(255),
    motivo_consulta character varying(255),
    estado character varying(20) DEFAULT 'reservada'::character varying NOT NULL,
    motivo_cancelacion character varying(255),
    registrado_por_user_id bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.citas OWNER TO postgres;

--
-- TOC entry 242 (class 1259 OID 20336)
-- Name: citas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.citas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.citas_id_seq OWNER TO postgres;

--
-- TOC entry 5262 (class 0 OID 0)
-- Dependencies: 242
-- Name: citas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.citas_id_seq OWNED BY public.citas.id;


--
-- TOC entry 239 (class 1259 OID 20300)
-- Name: disponibilidades; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.disponibilidades (
    id bigint NOT NULL,
    psicologo_id bigint NOT NULL,
    dia_semana smallint NOT NULL,
    hora_inicio time(0) without time zone NOT NULL,
    hora_fin time(0) without time zone NOT NULL,
    activo boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.disponibilidades OWNER TO postgres;

--
-- TOC entry 238 (class 1259 OID 20299)
-- Name: disponibilidades_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.disponibilidades_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.disponibilidades_id_seq OWNER TO postgres;

--
-- TOC entry 5263 (class 0 OID 0)
-- Dependencies: 238
-- Name: disponibilidades_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.disponibilidades_id_seq OWNED BY public.disponibilidades.id;


--
-- TOC entry 241 (class 1259 OID 20321)
-- Name: excepciones_agenda; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.excepciones_agenda (
    id bigint NOT NULL,
    psicologo_id bigint NOT NULL,
    fecha date NOT NULL,
    hora_inicio time(0) without time zone,
    motivo character varying(150) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.excepciones_agenda OWNER TO postgres;

--
-- TOC entry 240 (class 1259 OID 20320)
-- Name: excepciones_agenda_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.excepciones_agenda_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.excepciones_agenda_id_seq OWNER TO postgres;

--
-- TOC entry 5264 (class 0 OID 0)
-- Dependencies: 240
-- Name: excepciones_agenda_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.excepciones_agenda_id_seq OWNED BY public.excepciones_agenda.id;


--
-- TOC entry 231 (class 1259 OID 20214)
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- TOC entry 230 (class 1259 OID 20213)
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
-- TOC entry 5265 (class 0 OID 0)
-- Dependencies: 230
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- TOC entry 245 (class 1259 OID 20373)
-- Name: fichas_clinicas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.fichas_clinicas (
    id bigint NOT NULL,
    paciente_id bigint NOT NULL,
    codigo_expediente character varying(30) NOT NULL,
    fecha_apertura date NOT NULL,
    antecedentes text,
    motivo_consulta_inicial text,
    estado character varying(20) DEFAULT 'activo'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.fichas_clinicas OWNER TO postgres;

--
-- TOC entry 244 (class 1259 OID 20372)
-- Name: fichas_clinicas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.fichas_clinicas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.fichas_clinicas_id_seq OWNER TO postgres;

--
-- TOC entry 5266 (class 0 OID 0)
-- Dependencies: 244
-- Name: fichas_clinicas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.fichas_clinicas_id_seq OWNED BY public.fichas_clinicas.id;


--
-- TOC entry 229 (class 1259 OID 20199)
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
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
-- TOC entry 228 (class 1259 OID 20184)
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- TOC entry 227 (class 1259 OID 20183)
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
-- TOC entry 5267 (class 0 OID 0)
-- Dependencies: 227
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- TOC entry 220 (class 1259 OID 20116)
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- TOC entry 219 (class 1259 OID 20115)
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
-- TOC entry 5268 (class 0 OID 0)
-- Dependencies: 219
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- TOC entry 253 (class 1259 OID 20477)
-- Name: notificaciones_sistema; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.notificaciones_sistema (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    titulo character varying(120) NOT NULL,
    mensaje text NOT NULL,
    tipo character varying(30) DEFAULT 'info'::character varying NOT NULL,
    leida boolean DEFAULT false NOT NULL,
    url_destino character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.notificaciones_sistema OWNER TO postgres;

--
-- TOC entry 252 (class 1259 OID 20476)
-- Name: notificaciones_sistema_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.notificaciones_sistema_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.notificaciones_sistema_id_seq OWNER TO postgres;

--
-- TOC entry 5269 (class 0 OID 0)
-- Dependencies: 252
-- Name: notificaciones_sistema_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.notificaciones_sistema_id_seq OWNED BY public.notificaciones_sistema.id;


--
-- TOC entry 237 (class 1259 OID 20277)
-- Name: pacientes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.pacientes (
    id bigint NOT NULL,
    user_id bigint,
    dni character varying(8) NOT NULL,
    nombres character varying(80) NOT NULL,
    apellidos character varying(80) NOT NULL,
    tipo_paciente character varying(30) NOT NULL,
    carrera character varying(120),
    ciclo character varying(20),
    celular character varying(15),
    correo character varying(120),
    parentesco_referencia character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.pacientes OWNER TO postgres;

--
-- TOC entry 236 (class 1259 OID 20276)
-- Name: pacientes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.pacientes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.pacientes_id_seq OWNER TO postgres;

--
-- TOC entry 5270 (class 0 OID 0)
-- Dependencies: 236
-- Name: pacientes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.pacientes_id_seq OWNED BY public.pacientes.id;


--
-- TOC entry 233 (class 1259 OID 20238)
-- Name: padron_institucional; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.padron_institucional (
    id bigint NOT NULL,
    dni character varying(8) NOT NULL,
    nombres character varying(80) NOT NULL,
    apellidos character varying(80) NOT NULL,
    tipo_perfil character varying(30) NOT NULL,
    carrera character varying(120),
    ciclo character varying(20),
    celular character varying(15),
    correo_institucional character varying(120),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.padron_institucional OWNER TO postgres;

--
-- TOC entry 232 (class 1259 OID 20237)
-- Name: padron_institucional_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.padron_institucional_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.padron_institucional_id_seq OWNER TO postgres;

--
-- TOC entry 5271 (class 0 OID 0)
-- Dependencies: 232
-- Name: padron_institucional_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.padron_institucional_id_seq OWNED BY public.padron_institucional.id;


--
-- TOC entry 223 (class 1259 OID 20140)
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- TOC entry 235 (class 1259 OID 20252)
-- Name: psicologos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.psicologos (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    dni character varying(8) NOT NULL,
    nombres character varying(80) NOT NULL,
    apellidos character varying(80) NOT NULL,
    numero_colegiatura character varying(20),
    especialidad character varying(80) DEFAULT 'Psicología Educativa'::character varying NOT NULL,
    celular character varying(15),
    activo boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.psicologos OWNER TO postgres;

--
-- TOC entry 234 (class 1259 OID 20251)
-- Name: psicologos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.psicologos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.psicologos_id_seq OWNER TO postgres;

--
-- TOC entry 5272 (class 0 OID 0)
-- Dependencies: 234
-- Name: psicologos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.psicologos_id_seq OWNED BY public.psicologos.id;


--
-- TOC entry 251 (class 1259 OID 20456)
-- Name: reportes_casos; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.reportes_casos (
    id bigint NOT NULL,
    reportado_por_user_id bigint,
    nombre_reportante character varying(120) NOT NULL,
    contacto_reportante character varying(50),
    tipo_reportante character varying(30) NOT NULL,
    dni_afectado character varying(8),
    nombre_afectado character varying(150) NOT NULL,
    carrera_afectado character varying(120),
    celular_afectado character varying(15),
    descripcion_caso text NOT NULL,
    estado character varying(20) DEFAULT 'pendiente'::character varying NOT NULL,
    notas_psicologo text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.reportes_casos OWNER TO postgres;

--
-- TOC entry 250 (class 1259 OID 20455)
-- Name: reportes_casos_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.reportes_casos_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.reportes_casos_id_seq OWNER TO postgres;

--
-- TOC entry 5273 (class 0 OID 0)
-- Dependencies: 250
-- Name: reportes_casos_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.reportes_casos_id_seq OWNED BY public.reportes_casos.id;


--
-- TOC entry 247 (class 1259 OID 20397)
-- Name: sesiones_clinicas; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sesiones_clinicas (
    id bigint NOT NULL,
    ficha_clinica_id bigint NOT NULL,
    cita_id bigint,
    psicologo_id bigint NOT NULL,
    numero_sesion integer DEFAULT 1 NOT NULL,
    fecha_sesion date NOT NULL,
    modalidad character varying(20) DEFAULT 'presencial'::character varying NOT NULL,
    enlace_virtual character varying(255),
    diagnostico text NOT NULL,
    observaciones_privadas text NOT NULL,
    compromisos text,
    tareas_proxima_cita text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.sesiones_clinicas OWNER TO postgres;

--
-- TOC entry 246 (class 1259 OID 20396)
-- Name: sesiones_clinicas_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.sesiones_clinicas_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.sesiones_clinicas_id_seq OWNER TO postgres;

--
-- TOC entry 5274 (class 0 OID 0)
-- Dependencies: 246
-- Name: sesiones_clinicas_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.sesiones_clinicas_id_seq OWNED BY public.sesiones_clinicas.id;


--
-- TOC entry 224 (class 1259 OID 20149)
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 20126)
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    rol character varying(20) DEFAULT 'estudiante'::character varying NOT NULL,
    activo boolean DEFAULT true NOT NULL
);


ALTER TABLE public.users OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 20125)
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- TOC entry 5275 (class 0 OID 0)
-- Dependencies: 221
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- TOC entry 4974 (class 2604 OID 20436)
-- Name: actividades_grupales id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.actividades_grupales ALTER COLUMN id SET DEFAULT nextval('public.actividades_grupales_id_seq'::regclass);


--
-- TOC entry 4982 (class 2604 OID 20502)
-- Name: auditoria_eventos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.auditoria_eventos ALTER COLUMN id SET DEFAULT nextval('public.auditoria_eventos_id_seq'::regclass);


--
-- TOC entry 4966 (class 2604 OID 20340)
-- Name: citas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.citas ALTER COLUMN id SET DEFAULT nextval('public.citas_id_seq'::regclass);


--
-- TOC entry 4963 (class 2604 OID 20303)
-- Name: disponibilidades id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.disponibilidades ALTER COLUMN id SET DEFAULT nextval('public.disponibilidades_id_seq'::regclass);


--
-- TOC entry 4965 (class 2604 OID 20324)
-- Name: excepciones_agenda id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.excepciones_agenda ALTER COLUMN id SET DEFAULT nextval('public.excepciones_agenda_id_seq'::regclass);


--
-- TOC entry 4956 (class 2604 OID 20217)
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- TOC entry 4969 (class 2604 OID 20376)
-- Name: fichas_clinicas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fichas_clinicas ALTER COLUMN id SET DEFAULT nextval('public.fichas_clinicas_id_seq'::regclass);


--
-- TOC entry 4955 (class 2604 OID 20187)
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- TOC entry 4951 (class 2604 OID 20119)
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- TOC entry 4979 (class 2604 OID 20480)
-- Name: notificaciones_sistema id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notificaciones_sistema ALTER COLUMN id SET DEFAULT nextval('public.notificaciones_sistema_id_seq'::regclass);


--
-- TOC entry 4962 (class 2604 OID 20280)
-- Name: pacientes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pacientes ALTER COLUMN id SET DEFAULT nextval('public.pacientes_id_seq'::regclass);


--
-- TOC entry 4958 (class 2604 OID 20241)
-- Name: padron_institucional id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padron_institucional ALTER COLUMN id SET DEFAULT nextval('public.padron_institucional_id_seq'::regclass);


--
-- TOC entry 4959 (class 2604 OID 20255)
-- Name: psicologos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.psicologos ALTER COLUMN id SET DEFAULT nextval('public.psicologos_id_seq'::regclass);


--
-- TOC entry 4977 (class 2604 OID 20459)
-- Name: reportes_casos id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reportes_casos ALTER COLUMN id SET DEFAULT nextval('public.reportes_casos_id_seq'::regclass);


--
-- TOC entry 4971 (class 2604 OID 20400)
-- Name: sesiones_clinicas id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas ALTER COLUMN id SET DEFAULT nextval('public.sesiones_clinicas_id_seq'::regclass);


--
-- TOC entry 4952 (class 2604 OID 20129)
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- TOC entry 5248 (class 0 OID 20433)
-- Dependencies: 249
-- Data for Name: actividades_grupales; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.actividades_grupales (id, psicologo_id, tipo_actividad, titulo, carrera, ciclo, fecha, modalidad, enlace_virtual, cantidad_asistentes, descripcion, resultado_observado, created_at, updated_at) FROM stdin;
2	1	taller	El celular	Todas	\N	2026-12-15	presencial	\N	15	Mal uso del celular.	\N	2026-12-11 03:02:37	2026-12-11 03:03:23
\.


--
-- TOC entry 5254 (class 0 OID 20499)
-- Dependencies: 255
-- Data for Name: auditoria_eventos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.auditoria_eventos (id, user_id, accion, entidad, entidad_id, detalle, ip_address, created_at) FROM stdin;
1	1	SEED_INICIAL_EJECUTADO	Sistema	\N	Carga inicial de psicólogo, disponibilidad base, padrón y expediente de prueba.	127.0.0.1	2026-12-10 09:51:09
2	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 00:39:31
3	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 00:43:44
4	4	USUARIO_REGISTRADO	User	4	Registro de cuenta (estudiante_carrera) con DNI 74889900.	127.0.0.1	2026-12-11 00:48:54
5	4	LOGOUT	User	4	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 01:11:33
6	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 01:11:47
7	1	PADRON_CSV_IMPORTADO	PadronInstitucional	\N	Importación CSV: 3 registros guardados/actualizados, 0 filas omitidas.	127.0.0.1	2026-12-11 01:17:30
8	1	PACIENTE_REGISTRADO	Paciente	4	Registro rápido en consultorio: DNI 71223344 (estudiante_carrera).	127.0.0.1	2026-12-11 01:19:32
9	1	PACIENTE_REGISTRADO	Paciente	5	Registro rápido en consultorio: DNI 87654321 (familiar).	127.0.0.1	2026-12-11 01:22:54
10	1	EXCEPCION_AGENDA_CREADA	ExcepcionAgenda	1	Bloqueo en fecha 2026-12-12 (Todo el día): Feriado Institucional	127.0.0.1	2026-12-11 01:42:01
11	1	DISPONIBILIDAD_ACTUALIZADA	Disponibilidad	1	Actualización de bloques semanales de 40 min (08:00 - 14:30).	127.0.0.1	2026-12-11 01:43:05
12	1	EXCEPCION_AGENDA_CREADA	ExcepcionAgenda	2	Bloqueo en fecha 2026-12-14 (08:00): Reunión intitucional	127.0.0.1	2026-12-11 01:44:14
13	1	DISPONIBILIDAD_ACTUALIZADA	Disponibilidad	1	Actualización de bloques semanales de 40 min (08:00 - 14:30).	127.0.0.1	2026-12-11 01:44:20
14	1	EXCEPCION_AGENDA_ELIMINADA	ExcepcionAgenda	1	Eliminación de bloqueo fecha 2026-12-12	127.0.0.1	2026-12-11 01:44:36
15	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 01:57:00
16	2	LOGIN_EXITOSO	User	2	Inicio de sesión con rol estudiante.	127.0.0.1	2026-12-11 01:57:35
17	2	CITA_RESERVADA	Cita	1	Reserva para DNI 72459102 el 2026-12-14 08:40 (presencial).	127.0.0.1	2026-12-11 02:01:13
18	2	CITA_RESERVADA	Cita	2	Reserva para DNI 72459102 el 2026-12-14 09:20 (presencial).	127.0.0.1	2026-12-11 02:06:35
19	2	CITA_REPROGRAMADA	Cita	2	Reprogramada desde cita #1 hacia 2026-12-14 09:20.	127.0.0.1	2026-12-11 02:06:35
20	2	CITA_CANCELADA	Cita	2	Cancelación de cita (2026-12-14 09:20). Motivo: No tendré tiempo.	127.0.0.1	2026-12-11 02:07:22
21	2	LOGOUT	User	2	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 02:17:15
22	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 02:17:26
23	1	CITA_RESERVADA	Cita	3	Reserva para DNI 71223344 el 2026-12-14 10:40 (presencial).	127.0.0.1	2026-12-11 02:19:44
24	1	CITA_NO_SHOW	Cita	3	Inasistencia registrada para DNI 71223344.	127.0.0.1	2026-12-11 02:21:31
25	1	CITA_RESERVADA	Cita	4	Reserva para DNI 87654321 el 2026-12-14 09:20 (presencial).	127.0.0.1	2026-12-11 02:21:55
26	1	CITA_CANCELADA_PSICOLOGO	Cita	4	Cancelación desde consultorio (2026-12-14). Motivo: ocurrio un previsto	127.0.0.1	2026-12-11 02:22:12
27	1	CITA_RESERVADA	Cita	5	Reserva para DNI 72459102 el 2026-12-14 09:20 (presencial).	127.0.0.1	2026-12-11 02:23:11
28	1	CITA_CONFIRMADA	Cita	5	Cita confirmada para DNI 72459102.	127.0.0.1	2026-12-11 02:23:22
29	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 02:23:44
30	2	LOGIN_EXITOSO	User	2	Inicio de sesión con rol estudiante.	127.0.0.1	2026-12-11 02:23:51
31	2	LOGOUT	User	2	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 02:37:33
32	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 02:37:47
33	1	FICHA_CLINICA_CREADA	FichaClinica	2	Apertura automática de expediente EXP-2026-0004 para DNI 71223344.	127.0.0.1	2026-12-11 02:38:08
34	1	FICHA_CLINICA_CONSULTADA	FichaClinica	2	Consulta de expediente EXP-2026-0004 (DNI 71223344).	127.0.0.1	2026-12-11 02:38:08
35	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:39:21
36	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:40:13
37	1	SESION_CLINICA_CREADA	SesionClinica	2	Sesión #2 registrada con cifrado AES-256 en EXP-2026-0001.	127.0.0.1	2026-12-11 02:42:06
38	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:42:06
39	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:42:35
40	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:43:00
41	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:43:29
42	1	FICHA_CLINICA_ACTUALIZADA	FichaClinica	1	Actualización de datos generales cifrados en EXP-2026-0001.	127.0.0.1	2026-12-11 02:43:40
43	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:43:41
44	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:44:45
45	1	SESION_CLINICA_CREADA	SesionClinica	3	Sesión #3 registrada con cifrado AES-256 en EXP-2026-0001.	127.0.0.1	2026-12-11 02:46:38
46	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:46:38
47	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 02:47:13
48	1	FICHA_CLINICA_CONSULTADA	FichaClinica	1	Consulta de expediente EXP-2026-0001 (DNI 72459102).	127.0.0.1	2026-12-11 03:00:18
49	1	ACTIVIDAD_GRUPAL_CREADA	ActividadGrupal	1	Registro de charla: el alholismo (15 asistentes).	127.0.0.1	2026-12-11 03:01:36
50	1	ACTIVIDAD_GRUPAL_CREADA	ActividadGrupal	2	Registro de taller: El celular (15 asistentes).	127.0.0.1	2026-12-11 03:02:37
51	1	ACTIVIDAD_GRUPAL_ACTUALIZADA	ActividadGrupal	2	Actualización de taller: El celular.	127.0.0.1	2026-12-11 03:03:23
52	1	ACTIVIDAD_GRUPAL_ELIMINADA	ActividadGrupal	1	Eliminación de actividad grupal: el alholismo.	127.0.0.1	2026-12-11 03:03:45
53	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 03:17:05
54	\N	CASO_REPORTADO	ReporteCaso	1	Derivación registrada por familiar para David Ronaldo.	127.0.0.1	2026-12-11 03:18:51
55	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 03:19:20
56	1	CASO_ACTUALIZADO	ReporteCaso	1	Caso #1 actualizado a estado 'en_revision' (notas cifradas AES-256).	127.0.0.1	2026-12-11 03:21:37
57	1	USUARIO_DESACTIVADO	User	2	Cuenta de 72459102@istta.edu.pe desactivada mediante borrado lógico (HU-02).	127.0.0.1	2026-12-11 03:22:31
58	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 03:22:48
59	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 03:23:24
60	1	USUARIO_ACTIVADO	User	2	Cuenta de 72459102@istta.edu.pe activada mediante borrado lógico (HU-02).	127.0.0.1	2026-12-11 03:23:32
61	1	LOGOUT	User	1	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 03:24:12
62	2	LOGIN_EXITOSO	User	2	Inicio de sesión con rol estudiante.	127.0.0.1	2026-12-11 03:24:21
63	2	LOGOUT	User	2	Cierre de sesión voluntario.	127.0.0.1	2026-12-11 03:37:28
64	1	LOGIN_EXITOSO	User	1	Inicio de sesión con rol psicologo.	127.0.0.1	2026-12-11 03:37:39
65	1	REPORTE_PDF_EXPORTADO	Reporte	\N	Exportación de informe PDF del 2026-12-01 al 2026-12-31 (sin datos sensibles).	127.0.0.1	2026-12-11 03:39:28
66	1	REPORTE_CSV_EXPORTADO	Reporte	\N	Exportación de informe CSV/Excel del 2026-12-01 al 2026-12-31.	127.0.0.1	2026-12-11 03:40:52
\.


--
-- TOC entry 5224 (class 0 OID 20161)
-- Dependencies: 225
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- TOC entry 5225 (class 0 OID 20172)
-- Dependencies: 226
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- TOC entry 5242 (class 0 OID 20337)
-- Dependencies: 243
-- Data for Name: citas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.citas (id, paciente_id, psicologo_id, fecha, hora_inicio, hora_fin, modalidad, enlace_virtual, motivo_consulta, estado, motivo_cancelacion, registrado_por_user_id, created_at, updated_at) FROM stdin;
1	1	1	2026-12-14	08:40:00	09:20:00	presencial	\N	\N	reprogramada	Reprogramada hacia 2026-12-14 09:20	2	2026-12-11 02:01:13	2026-12-11 02:06:35
2	1	1	2026-12-14	09:20:00	10:00:00	presencial	\N	\N	cancelada	No tendré tiempo.	2	2026-12-11 02:06:35	2026-12-11 02:07:22
3	4	1	2026-12-14	10:40:00	11:20:00	presencial	\N	\N	no_show	\N	1	2026-12-11 02:19:44	2026-12-11 02:21:31
4	5	1	2026-12-14	09:20:00	10:00:00	presencial	\N	\N	cancelada	ocurrio un previsto	1	2026-12-11 02:21:55	2026-12-11 02:22:12
5	1	1	2026-12-14	09:20:00	10:00:00	presencial	\N	\N	atendida	\N	1	2026-12-11 02:23:11	2026-12-11 02:46:38
\.


--
-- TOC entry 5238 (class 0 OID 20300)
-- Dependencies: 239
-- Data for Name: disponibilidades; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.disponibilidades (id, psicologo_id, dia_semana, hora_inicio, hora_fin, activo, created_at, updated_at) FROM stdin;
1	1	1	08:00:00	08:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
2	1	1	08:40:00	09:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
3	1	1	09:20:00	10:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
4	1	1	10:00:00	10:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
5	1	1	10:40:00	11:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
6	1	1	11:20:00	12:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
7	1	1	12:00:00	12:40:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
8	1	1	12:40:00	13:20:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
9	1	1	13:20:00	14:00:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
10	1	2	08:00:00	08:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
11	1	2	08:40:00	09:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
12	1	2	09:20:00	10:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
13	1	2	10:00:00	10:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
14	1	2	10:40:00	11:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
15	1	2	11:20:00	12:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
16	1	2	12:00:00	12:40:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
17	1	2	12:40:00	13:20:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
18	1	2	13:20:00	14:00:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
19	1	3	08:00:00	08:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
20	1	3	08:40:00	09:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
21	1	3	09:20:00	10:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
22	1	3	10:00:00	10:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
23	1	3	10:40:00	11:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
24	1	3	11:20:00	12:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
25	1	3	12:00:00	12:40:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
26	1	3	12:40:00	13:20:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
27	1	3	13:20:00	14:00:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
28	1	4	08:00:00	08:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
29	1	4	08:40:00	09:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
30	1	4	09:20:00	10:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
31	1	4	10:00:00	10:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
32	1	4	10:40:00	11:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
33	1	4	11:20:00	12:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
34	1	4	12:00:00	12:40:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
35	1	4	12:40:00	13:20:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
36	1	4	13:20:00	14:00:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
37	1	5	08:00:00	08:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
38	1	5	08:40:00	09:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
39	1	5	09:20:00	10:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
40	1	5	10:00:00	10:40:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
41	1	5	10:40:00	11:20:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
42	1	5	11:20:00	12:00:00	t	2026-12-10 09:51:08	2026-12-10 09:51:08
43	1	5	12:00:00	12:40:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
44	1	5	12:40:00	13:20:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
45	1	5	13:20:00	14:00:00	f	2026-12-10 09:51:08	2026-12-10 09:51:08
\.


--
-- TOC entry 5240 (class 0 OID 20321)
-- Dependencies: 241
-- Data for Name: excepciones_agenda; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.excepciones_agenda (id, psicologo_id, fecha, hora_inicio, motivo, created_at, updated_at) FROM stdin;
2	1	2026-12-14	08:00:00	Reunión intitucional	2026-12-11 01:44:14	2026-12-11 01:44:14
\.


--
-- TOC entry 5230 (class 0 OID 20214)
-- Dependencies: 231
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- TOC entry 5244 (class 0 OID 20373)
-- Dependencies: 245
-- Data for Name: fichas_clinicas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.fichas_clinicas (id, paciente_id, codigo_expediente, fecha_apertura, antecedentes, motivo_consulta_inicial, estado, created_at, updated_at) FROM stdin;
1	1	EXP-2026-0001	2026-12-10	eyJpdiI6InFUeTh0WTJZN3dSS1htWER6cWZFcEE9PSIsInZhbHVlIjoiOThiek05clg5SE5pQlNCREh3TGFjZ05tajdnYUxOejVxWWRGZmdnVGNSWUpqTTlOblIyWG9GbHRuY3BRcWJmMSIsIm1hYyI6IjlkZjViZDYyMDJlZGJjM2Y5MWI5YWJlNzhiMjA5OGE0MDhkMjZmYTM1ZGY2ZDBiMTBlZWE5MzdiNzhjMGUwMWQiLCJ0YWciOiIifQ==	eyJpdiI6InAyT0Q1MGRVN0VyOHV6ZVp5cHE4QWc9PSIsInZhbHVlIjoiQ1NHMGQyOWUxam9McXdiOERzbzBzYTU2MUswSU1zV01Pb1UxQ1l4MUdzOVNLNjBnRGYzNnZOempjKzdkb3REcUpKY1N4UFNOcEZpSUx3T240SGlINmc9PSIsIm1hYyI6IjQxMDRhZmUyNTg1YWU4OWYzMjAwZDM3OWVmOWQyMTcxNWMwMWRjNDc0ZTM3NDczYWQzZmI0ZjU5MDY2ZGEwNWYiLCJ0YWciOiIifQ==	activo	2026-12-10 09:51:09	2026-12-10 09:51:09
2	4	EXP-2026-0004	2026-12-11	\N	\N	activo	2026-12-11 02:38:08	2026-12-11 02:38:08
\.


--
-- TOC entry 5228 (class 0 OID 20199)
-- Dependencies: 229
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- TOC entry 5227 (class 0 OID 20184)
-- Dependencies: 228
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- TOC entry 5219 (class 0 OID 20116)
-- Dependencies: 220
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_12_10_000001_add_rol_y_activo_to_users_table	2
5	2026_12_10_000002_create_padron_institucional_table	2
6	2026_12_10_000003_create_psicologos_table	2
7	2026_12_10_000004_create_pacientes_table	2
8	2026_12_10_000005_create_disponibilidades_table	2
9	2026_12_10_000006_create_excepciones_agenda_table	2
10	2026_12_10_000007_create_citas_table	2
11	2026_12_10_000008_create_fichas_clinicas_table	2
12	2026_12_10_000009_create_sesiones_clinicas_table	2
13	2026_12_10_000010_create_actividades_grupales_table	2
14	2026_12_10_000011_create_reportes_casos_table	2
15	2026_12_10_000012_create_notificaciones_sistema_table	2
16	2026_12_10_000013_create_auditoria_eventos_table	2
\.


--
-- TOC entry 5252 (class 0 OID 20477)
-- Dependencies: 253
-- Data for Name: notificaciones_sistema; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.notificaciones_sistema (id, user_id, titulo, mensaje, tipo, leida, url_destino, created_at, updated_at) FROM stdin;
1	1	Nueva cita reservada	Lucía Fernanda García Moreno reservó cita para el 14/12/2026 a las 08:40 (presencial).	cita	f	\N	2026-12-11 02:01:13	2026-12-11 02:01:13
2	1	Nueva cita reservada	Lucía Fernanda García Moreno reservó cita para el 14/12/2026 a las 09:20 (presencial).	cita	f	\N	2026-12-11 02:06:35	2026-12-11 02:06:35
3	1	Cita cancelada (cupo liberado)	Lucía Fernanda García Moreno canceló su cita del 14/12/2026 (09:20). Motivo: No tendré tiempo.	cancelacion	f	\N	2026-12-11 02:07:22	2026-12-11 02:07:22
4	1	Nueva cita reservada	Juan Carlos Quispe Mamani reservó cita para el 14/12/2026 a las 10:40 (presencial).	cita	f	\N	2026-12-11 02:19:44	2026-12-11 02:19:44
5	1	Nueva cita reservada	Juan Bautista Quispe Uscapi reservó cita para el 14/12/2026 a las 09:20 (presencial).	cita	f	\N	2026-12-11 02:21:55	2026-12-11 02:21:55
6	1	Nueva cita reservada	Lucía Fernanda García Moreno reservó cita para el 14/12/2026 a las 09:20 (presencial).	cita	f	\N	2026-12-11 02:23:11	2026-12-11 02:23:11
7	2	Cita programada por Psicología	Se agendó tu cita para el 14/12/2026 a las 09:20 (presencial).	cita	f	\N	2026-12-11 02:23:11	2026-12-11 02:23:11
8	2	Cita confirmada	Tu cita del 14/12/2026 a las 09:20 ha sido confirmada.	cita	f	\N	2026-12-11 02:23:22	2026-12-11 02:23:22
9	2	Atención psicológica registrada	Tu cita del 14/12/2026 fue atendida correctamente. Recuerda cumplir los compromisos acordados.	cita	f	\N	2026-12-11 02:46:38	2026-12-11 02:46:38
10	1	Nuevo caso reportado / derivado	Carmen C Ch (familiar) reportó el caso de David Ronaldo.	reporte_caso	f	\N	2026-12-11 03:18:51	2026-12-11 03:18:51
\.


--
-- TOC entry 5236 (class 0 OID 20277)
-- Dependencies: 237
-- Data for Name: pacientes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.pacientes (id, user_id, dni, nombres, apellidos, tipo_paciente, carrera, ciclo, celular, correo, parentesco_referencia, created_at, updated_at) FROM stdin;
1	2	72459102	Lucía Fernanda	García Moreno	estudiante_carrera	Desarrollo de Sistemas de Información	IV Ciclo	984556677	72459102@istta.edu.pe	\N	2026-12-10 09:51:09	2026-12-10 09:51:09
2	3	23948120	Carlos Alberto	Mendoza Rojas	docente	Mecatrónica Automotriz	Docente	984998877	23948120@istta.edu.pe	\N	2026-12-10 09:51:09	2026-12-10 09:51:09
3	4	74889900	Diego Alonso	Huamán Quispe	estudiante_carrera	Contabilidad	II Ciclo	972021234	diegoalonsohq@istta.edu.pe	\N	2026-12-11 00:48:54	2026-12-11 00:48:54
4	\N	71223344	Juan Carlos	Quispe Mamani	estudiante_carrera	Desarrollo de Sistemas de Información	IV Ciclo	984112233	71223344@istta.edu.pe	\N	2026-12-11 01:19:32	2026-12-11 01:19:32
5	\N	87654321	Juan Bautista	Quispe Uscapi	familiar	Familiar / Apoderado	N/A	913376486	\N	Juan Carlos (IV-DSI)	2026-12-11 01:22:54	2026-12-11 01:22:54
\.


--
-- TOC entry 5232 (class 0 OID 20238)
-- Dependencies: 233
-- Data for Name: padron_institucional; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.padron_institucional (id, dni, nombres, apellidos, tipo_perfil, carrera, ciclo, celular, correo_institucional, created_at, updated_at) FROM stdin;
1	72459102	Lucía Fernanda	García Moreno	estudiante_carrera	Desarrollo de Sistemas de Información	IV Ciclo	984556677	72459102@istta.edu.pe	2026-12-10 09:51:08	2026-12-10 09:51:08
2	74889900	Diego Alonso	Huamán Quispe	estudiante_carrera	Contabilidad	II Ciclo	984334455	74889900@istta.edu.pe	2026-12-10 09:51:08	2026-12-10 09:51:08
3	76112233	Valeria Sofía	Ccahuana Mamani	estudiante_cbt	CBT - Ciclo Básico Tecnológico	CBT	984778899	76112233@istta.edu.pe	2026-12-10 09:51:08	2026-12-10 09:51:08
4	23948120	Carlos Alberto	Mendoza Rojas	docente	Mecatrónica Automotriz	Docente	984998877	23948120@istta.edu.pe	2026-12-10 09:51:08	2026-12-10 09:51:08
5	71223344	Juan Carlos	Quispe Mamani	estudiante_carrera	Desarrollo de Sistemas de Información	IV Ciclo	984112233	71223344@istta.edu.pe	2026-12-11 01:17:30	2026-12-11 01:17:30
6	72334455	Ana Lucía	Condori Flores	estudiante_cbt	CBT - Ciclo Básico Tecnológico	CBT	984223344	72334455@istta.edu.pe	2026-12-11 01:17:30	2026-12-11 01:17:30
7	23445566	Luis Alberto	Paredes Vargas	docente	Contabilidad	Docente	984334455	l.paredes@istta.edu.pe	2026-12-11 01:17:30	2026-12-11 01:17:30
\.


--
-- TOC entry 5222 (class 0 OID 20140)
-- Dependencies: 223
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- TOC entry 5234 (class 0 OID 20252)
-- Dependencies: 235
-- Data for Name: psicologos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.psicologos (id, user_id, dni, nombres, apellidos, numero_colegiatura, especialidad, celular, activo, created_at, updated_at) FROM stdin;
1	1	41234567	David	Tisoc	C.Ps.P. 24891	Psicología Educativa y Tutoría	984112233	t	2026-12-10 09:51:08	2026-12-11 03:50:05
\.


--
-- TOC entry 5250 (class 0 OID 20456)
-- Dependencies: 251
-- Data for Name: reportes_casos; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.reportes_casos (id, reportado_por_user_id, nombre_reportante, contacto_reportante, tipo_reportante, dni_afectado, nombre_afectado, carrera_afectado, celular_afectado, descripcion_caso, estado, notas_psicologo, created_at, updated_at) FROM stdin;
1	\N	Carmen C Ch	972021234	familiar	\N	David Ronaldo	\N	\N	Depresión	en_revision	eyJpdiI6IitKbTRSS09RSUptWDhiay95YzJHRlE9PSIsInZhbHVlIjoiNm5aeVdkZHZBYlB6MGpZTWVmZ0ZVZz09IiwibWFjIjoiNzc0YzBhMTRkNjJmNjY2YTQzN2VkN2IzNmQwYTAyNDdlYTEzOThiZjQ2ZDExM2IwYjVkMDAyOTg0YTc1YzYxMyIsInRhZyI6IiJ9	2026-12-11 03:18:51	2026-12-11 03:21:37
\.


--
-- TOC entry 5246 (class 0 OID 20397)
-- Dependencies: 247
-- Data for Name: sesiones_clinicas; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sesiones_clinicas (id, ficha_clinica_id, cita_id, psicologo_id, numero_sesion, fecha_sesion, modalidad, enlace_virtual, diagnostico, observaciones_privadas, compromisos, tareas_proxima_cita, created_at, updated_at) FROM stdin;
1	1	\N	1	1	2026-12-10	presencial	\N	eyJpdiI6Imtwd0ErRERDeDNnZG1ST2swamZDc1E9PSIsInZhbHVlIjoiK0E0aHpjcDdjTkNoV2sraFN1cEJqWk5aNWthbUVLdUpRdjRpKy9IRVdsQ2dST2pUbnlOZkFmUHdTdVdRMUxpOVVFTnltVUYwYTRvL1ZFYjROVU05MWc9PSIsIm1hYyI6IjYxZGI1YjMxNjk5YzM5OGFjZjljNzc5MWE2MWJiNjMxZDNhNDI3OWNiMDdkYTUyZjIwZWU1ZTQ2Zjc5MjMzN2UiLCJ0YWciOiIifQ==	eyJpdiI6IjdYRlV5NDE2bmtnY2JCT2Y3NklyZEE9PSIsInZhbHVlIjoiV25BYXduU3l4SXhrMTIweHlkYUhWVHo0MEwydVljQ3J0Q1JqKzRUemdFd00rSWF3SmdrMm1keGt2bkdqeitMOEUzNFR1Q0c0K2lUbzJuNFhSVXRGUjBSYnhPMmhvS2hWMU9qMGVrQUtDeVBQeEkvbXROa1ZnVm9id3dmdlZMZHMiLCJtYWMiOiJjNzUzNmIyMjNiZjg2N2U2NWY3ZWM2ZjEzMzNjYjQ3ZjMwMGU2YjVlZGJiMDgxY2NhMDI5Yjc2MDEyNTM1ZTg5IiwidGFnIjoiIn0=	eyJpdiI6IkZtbHNZZ0gyQmJJRldDc3VESmNqUEE9PSIsInZhbHVlIjoiOHVaQW95MnZweDlGdnFTRzF1TW1MSld6Yk1HT0p6OFFFRGJNSlE4L1FPWGJ0ZEp3aWNWeHgvVkx6WkkxVFJodSIsIm1hYyI6Ijk1NjA1MDcxNmE3OGJjY2FmYmVlOTljZGM0NDQ0ZTE5M2Y0NDBiMmQxNWJmYTUxZjI1MjczZDdlODRlNTE2YzUiLCJ0YWciOiIifQ==	eyJpdiI6IjU2M1NKaVYwaXNVTU9aaDViMmdiWWc9PSIsInZhbHVlIjoiT1RHL2VLSUxEaUMwMUhxcXlRUDlhMXFaNXlpSkRlZHdpUFVoOTN2eFVENzVodkM1dlErcU80c1V0b3g5T2pXTSIsIm1hYyI6IjZiMjhhNjNmYTU5NjY3MzE0NGIzNzI4YzdlNjY0NjI1NzE3MmMzNzZiM2QxNGE4MGE1MTRkYmI2NWNmMTRkOTAiLCJ0YWciOiIifQ==	2026-12-10 09:51:09	2026-12-10 09:51:09
2	1	\N	1	2	2026-12-14	presencial	\N	eyJpdiI6IjlreWZ1VEN0QUFPYnRWZisvVWtIQXc9PSIsInZhbHVlIjoidkpGL1JZS1JJOERZSERicURORUlYUT09IiwibWFjIjoiMGQwYjBmMWIxODVjZTBhNDdjOWY0NzEzZTg3MjQ5N2U0NjZkNTlkMWZhMzdiODYyOWY0M2ZlZDU1ZjI3MTUwZiIsInRhZyI6IiJ9	eyJpdiI6InlEVHpINVA4UHRVbW56bVMxWUJkZ1E9PSIsInZhbHVlIjoiK3Z0MnVSQXl0UDBtNW5sSFUxWEhGZz09IiwibWFjIjoiNmU2YmE0NWFlNDIwYjZjYWZjZDUyNDdmNWQyMTU1OTdiZDI5Y2RmNThiZWYyYTViY2RjYTBlYzM1M2RjZTQ1NSIsInRhZyI6IiJ9	\N	\N	2026-12-11 02:42:06	2026-12-11 02:42:06
3	1	5	1	3	2026-12-14	presencial	\N	eyJpdiI6IkdKL0M3VktZbHB2UzREYTFlT0VqQ1E9PSIsInZhbHVlIjoicUZiQVlDVGM4czlEemZzcFg1dnhoQT09IiwibWFjIjoiZjllZDY4ZTQwMzE5N2JlNjEyMzI0Njg5YTlkZDE4Yzg4NzM2NjEzYTg1Y2FiZWY3YzgzMDE3NjQ0NzQ1MWYxZSIsInRhZyI6IiJ9	eyJpdiI6InIyWkoyM0puYzZVcFl0Zk5lNUs2enc9PSIsInZhbHVlIjoiNEJBTHpnR0REZWZlZXRqcGRjNERuZz09IiwibWFjIjoiZGM1YmMwY2E4MzFmODQ0NTJmNzNmMDFhNmUwZTkzNDQ1NzFiMjc4ZGYwNjYxZjYzYTkxNDRjZTVhNzZjYWI2NCIsInRhZyI6IiJ9	\N	\N	2026-12-11 02:46:38	2026-12-11 02:46:38
\.


--
-- TOC entry 5223 (class 0 OID 20149)
-- Dependencies: 224
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
IjX71IMXABfpYTZt0DGjeF7e28b5jQuIFJYPkDUS	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36	eyJfdG9rZW4iOiJsTEhNSXFPTDZmSTlVZWU3UGM2Sk5QVThWV1YyV05ad25vRWU5UTR1IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3BzaWNvbG9nb1wvcmVwb3J0ZXMiLCJyb3V0ZSI6InBzaWNvbG9nby5yZXBvcnRlcy5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJkNDRmNjBiN2M2ZjA4MWUzNGI0MWI2NzhjYmNhZWZlY2M0MGIzZTQyODcyNTBiNThjMTI3MzlkM2MxZjYzMWQyIn0=	1796979078
\.


--
-- TOC entry 5221 (class 0 OID 20126)
-- Dependencies: 222
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, rol, activo) FROM stdin;
3	Carlos Alberto Mendoza Rojas	23948120@istta.edu.pe	\N	$2y$12$Yx897XbaDgl8gdGUGfhd..sF7TVoam4..ydkyDdLq3xxtakbnF2Tm	\N	2026-12-10 09:51:09	2026-12-10 09:51:09	docente	t
4	Diego Alonso Huamán Quispe	diegoalonsohq@istta.edu.pe	\N	$2y$12$FmsWBTkTMwwandI7RBXSoOLQ1bIFYFnhRvApHeqWPvCSCHtmDRBXm	\N	2026-12-11 00:48:54	2026-12-11 00:48:54	estudiante	t
2	Lucía Fernanda García Moreno	72459102@istta.edu.pe	\N	$2y$12$vSoqJNMz75u/pxX2Vhz3EuxliXHCJmUjDV8IiGPbsQT7.X2qBKrd2	\N	2026-12-10 09:51:09	2026-12-11 03:23:32	estudiante	t
1	Lic. David Tisoc	psicologia@istta.edu.pe	\N	$2y$12$yts8Y6Tp6//6A/nI7NGhi.dE.aPgwH17Z7tYEe/CVaimTYSBWDxI6	\N	2026-12-10 09:51:08	2026-12-11 03:49:15	psicologo	t
\.


--
-- TOC entry 5276 (class 0 OID 0)
-- Dependencies: 248
-- Name: actividades_grupales_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.actividades_grupales_id_seq', 2, true);


--
-- TOC entry 5277 (class 0 OID 0)
-- Dependencies: 254
-- Name: auditoria_eventos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.auditoria_eventos_id_seq', 66, true);


--
-- TOC entry 5278 (class 0 OID 0)
-- Dependencies: 242
-- Name: citas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.citas_id_seq', 5, true);


--
-- TOC entry 5279 (class 0 OID 0)
-- Dependencies: 238
-- Name: disponibilidades_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.disponibilidades_id_seq', 45, true);


--
-- TOC entry 5280 (class 0 OID 0)
-- Dependencies: 240
-- Name: excepciones_agenda_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.excepciones_agenda_id_seq', 2, true);


--
-- TOC entry 5281 (class 0 OID 0)
-- Dependencies: 230
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- TOC entry 5282 (class 0 OID 0)
-- Dependencies: 244
-- Name: fichas_clinicas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.fichas_clinicas_id_seq', 2, true);


--
-- TOC entry 5283 (class 0 OID 0)
-- Dependencies: 227
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- TOC entry 5284 (class 0 OID 0)
-- Dependencies: 219
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 16, true);


--
-- TOC entry 5285 (class 0 OID 0)
-- Dependencies: 252
-- Name: notificaciones_sistema_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.notificaciones_sistema_id_seq', 10, true);


--
-- TOC entry 5286 (class 0 OID 0)
-- Dependencies: 236
-- Name: pacientes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.pacientes_id_seq', 5, true);


--
-- TOC entry 5287 (class 0 OID 0)
-- Dependencies: 232
-- Name: padron_institucional_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.padron_institucional_id_seq', 7, true);


--
-- TOC entry 5288 (class 0 OID 0)
-- Dependencies: 234
-- Name: psicologos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.psicologos_id_seq', 1, true);


--
-- TOC entry 5289 (class 0 OID 0)
-- Dependencies: 250
-- Name: reportes_casos_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.reportes_casos_id_seq', 1, true);


--
-- TOC entry 5290 (class 0 OID 0)
-- Dependencies: 246
-- Name: sesiones_clinicas_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.sesiones_clinicas_id_seq', 3, true);


--
-- TOC entry 5291 (class 0 OID 0)
-- Dependencies: 221
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 4, true);


--
-- TOC entry 5049 (class 2606 OID 20449)
-- Name: actividades_grupales actividades_grupales_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.actividades_grupales
    ADD CONSTRAINT actividades_grupales_pkey PRIMARY KEY (id);


--
-- TOC entry 5055 (class 2606 OID 20511)
-- Name: auditoria_eventos auditoria_eventos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.auditoria_eventos
    ADD CONSTRAINT auditoria_eventos_pkey PRIMARY KEY (id);


--
-- TOC entry 5001 (class 2606 OID 20181)
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- TOC entry 4998 (class 2606 OID 20170)
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- TOC entry 5036 (class 2606 OID 20354)
-- Name: citas citas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.citas
    ADD CONSTRAINT citas_pkey PRIMARY KEY (id);


--
-- TOC entry 5029 (class 2606 OID 20319)
-- Name: disponibilidades disponibilidad_bloque_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.disponibilidades
    ADD CONSTRAINT disponibilidad_bloque_unique UNIQUE (psicologo_id, dia_semana, hora_inicio);


--
-- TOC entry 5031 (class 2606 OID 20312)
-- Name: disponibilidades disponibilidades_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.disponibilidades
    ADD CONSTRAINT disponibilidades_pkey PRIMARY KEY (id);


--
-- TOC entry 5033 (class 2606 OID 20330)
-- Name: excepciones_agenda excepciones_agenda_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.excepciones_agenda
    ADD CONSTRAINT excepciones_agenda_pkey PRIMARY KEY (id);


--
-- TOC entry 5009 (class 2606 OID 20229)
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- TOC entry 5011 (class 2606 OID 20232)
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- TOC entry 5039 (class 2606 OID 20395)
-- Name: fichas_clinicas fichas_clinicas_codigo_expediente_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fichas_clinicas
    ADD CONSTRAINT fichas_clinicas_codigo_expediente_unique UNIQUE (codigo_expediente);


--
-- TOC entry 5041 (class 2606 OID 20393)
-- Name: fichas_clinicas fichas_clinicas_paciente_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fichas_clinicas
    ADD CONSTRAINT fichas_clinicas_paciente_id_unique UNIQUE (paciente_id);


--
-- TOC entry 5043 (class 2606 OID 20386)
-- Name: fichas_clinicas fichas_clinicas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fichas_clinicas
    ADD CONSTRAINT fichas_clinicas_pkey PRIMARY KEY (id);


--
-- TOC entry 5006 (class 2606 OID 20212)
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- TOC entry 5003 (class 2606 OID 20197)
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- TOC entry 4985 (class 2606 OID 20124)
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- TOC entry 5053 (class 2606 OID 20492)
-- Name: notificaciones_sistema notificaciones_sistema_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notificaciones_sistema
    ADD CONSTRAINT notificaciones_sistema_pkey PRIMARY KEY (id);


--
-- TOC entry 5023 (class 2606 OID 20298)
-- Name: pacientes pacientes_dni_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pacientes
    ADD CONSTRAINT pacientes_dni_unique UNIQUE (dni);


--
-- TOC entry 5025 (class 2606 OID 20289)
-- Name: pacientes pacientes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pacientes
    ADD CONSTRAINT pacientes_pkey PRIMARY KEY (id);


--
-- TOC entry 5027 (class 2606 OID 20296)
-- Name: pacientes pacientes_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pacientes
    ADD CONSTRAINT pacientes_user_id_unique UNIQUE (user_id);


--
-- TOC entry 5013 (class 2606 OID 20250)
-- Name: padron_institucional padron_institucional_dni_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padron_institucional
    ADD CONSTRAINT padron_institucional_dni_unique UNIQUE (dni);


--
-- TOC entry 5015 (class 2606 OID 20248)
-- Name: padron_institucional padron_institucional_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.padron_institucional
    ADD CONSTRAINT padron_institucional_pkey PRIMARY KEY (id);


--
-- TOC entry 4991 (class 2606 OID 20148)
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- TOC entry 5017 (class 2606 OID 20275)
-- Name: psicologos psicologos_dni_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.psicologos
    ADD CONSTRAINT psicologos_dni_unique UNIQUE (dni);


--
-- TOC entry 5019 (class 2606 OID 20266)
-- Name: psicologos psicologos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.psicologos
    ADD CONSTRAINT psicologos_pkey PRIMARY KEY (id);


--
-- TOC entry 5021 (class 2606 OID 20273)
-- Name: psicologos psicologos_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.psicologos
    ADD CONSTRAINT psicologos_user_id_unique UNIQUE (user_id);


--
-- TOC entry 5051 (class 2606 OID 20470)
-- Name: reportes_casos reportes_casos_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reportes_casos
    ADD CONSTRAINT reportes_casos_pkey PRIMARY KEY (id);


--
-- TOC entry 5045 (class 2606 OID 20431)
-- Name: sesiones_clinicas sesiones_clinicas_cita_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas
    ADD CONSTRAINT sesiones_clinicas_cita_id_unique UNIQUE (cita_id);


--
-- TOC entry 5047 (class 2606 OID 20414)
-- Name: sesiones_clinicas sesiones_clinicas_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas
    ADD CONSTRAINT sesiones_clinicas_pkey PRIMARY KEY (id);


--
-- TOC entry 4994 (class 2606 OID 20158)
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- TOC entry 4987 (class 2606 OID 20139)
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- TOC entry 4989 (class 2606 OID 20137)
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- TOC entry 4996 (class 1259 OID 20171)
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- TOC entry 4999 (class 1259 OID 20182)
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- TOC entry 5034 (class 1259 OID 20371)
-- Name: citas_bloque_activo_unique; Type: INDEX; Schema: public; Owner: postgres
--

CREATE UNIQUE INDEX citas_bloque_activo_unique ON public.citas USING btree (psicologo_id, fecha, hora_inicio) WHERE ((estado)::text <> ALL ((ARRAY['cancelada'::character varying, 'reprogramada'::character varying])::text[]));


--
-- TOC entry 5037 (class 1259 OID 20370)
-- Name: citas_psicologo_id_fecha_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX citas_psicologo_id_fecha_index ON public.citas USING btree (psicologo_id, fecha);


--
-- TOC entry 5007 (class 1259 OID 20230)
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- TOC entry 5004 (class 1259 OID 20198)
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- TOC entry 4992 (class 1259 OID 20160)
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- TOC entry 4995 (class 1259 OID 20159)
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- TOC entry 5067 (class 2606 OID 20450)
-- Name: actividades_grupales actividades_grupales_psicologo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.actividades_grupales
    ADD CONSTRAINT actividades_grupales_psicologo_id_foreign FOREIGN KEY (psicologo_id) REFERENCES public.psicologos(id) ON DELETE RESTRICT;


--
-- TOC entry 5070 (class 2606 OID 20512)
-- Name: auditoria_eventos auditoria_eventos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.auditoria_eventos
    ADD CONSTRAINT auditoria_eventos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5060 (class 2606 OID 20355)
-- Name: citas citas_paciente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.citas
    ADD CONSTRAINT citas_paciente_id_foreign FOREIGN KEY (paciente_id) REFERENCES public.pacientes(id) ON DELETE RESTRICT;


--
-- TOC entry 5061 (class 2606 OID 20360)
-- Name: citas citas_psicologo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.citas
    ADD CONSTRAINT citas_psicologo_id_foreign FOREIGN KEY (psicologo_id) REFERENCES public.psicologos(id) ON DELETE RESTRICT;


--
-- TOC entry 5062 (class 2606 OID 20365)
-- Name: citas citas_registrado_por_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.citas
    ADD CONSTRAINT citas_registrado_por_user_id_foreign FOREIGN KEY (registrado_por_user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5058 (class 2606 OID 20313)
-- Name: disponibilidades disponibilidades_psicologo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.disponibilidades
    ADD CONSTRAINT disponibilidades_psicologo_id_foreign FOREIGN KEY (psicologo_id) REFERENCES public.psicologos(id) ON DELETE CASCADE;


--
-- TOC entry 5059 (class 2606 OID 20331)
-- Name: excepciones_agenda excepciones_agenda_psicologo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.excepciones_agenda
    ADD CONSTRAINT excepciones_agenda_psicologo_id_foreign FOREIGN KEY (psicologo_id) REFERENCES public.psicologos(id) ON DELETE CASCADE;


--
-- TOC entry 5063 (class 2606 OID 20387)
-- Name: fichas_clinicas fichas_clinicas_paciente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.fichas_clinicas
    ADD CONSTRAINT fichas_clinicas_paciente_id_foreign FOREIGN KEY (paciente_id) REFERENCES public.pacientes(id) ON DELETE CASCADE;


--
-- TOC entry 5069 (class 2606 OID 20493)
-- Name: notificaciones_sistema notificaciones_sistema_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.notificaciones_sistema
    ADD CONSTRAINT notificaciones_sistema_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5057 (class 2606 OID 20290)
-- Name: pacientes pacientes_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.pacientes
    ADD CONSTRAINT pacientes_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5056 (class 2606 OID 20267)
-- Name: psicologos psicologos_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.psicologos
    ADD CONSTRAINT psicologos_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- TOC entry 5068 (class 2606 OID 20471)
-- Name: reportes_casos reportes_casos_reportado_por_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.reportes_casos
    ADD CONSTRAINT reportes_casos_reportado_por_user_id_foreign FOREIGN KEY (reportado_por_user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- TOC entry 5064 (class 2606 OID 20420)
-- Name: sesiones_clinicas sesiones_clinicas_cita_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas
    ADD CONSTRAINT sesiones_clinicas_cita_id_foreign FOREIGN KEY (cita_id) REFERENCES public.citas(id) ON DELETE SET NULL;


--
-- TOC entry 5065 (class 2606 OID 20415)
-- Name: sesiones_clinicas sesiones_clinicas_ficha_clinica_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas
    ADD CONSTRAINT sesiones_clinicas_ficha_clinica_id_foreign FOREIGN KEY (ficha_clinica_id) REFERENCES public.fichas_clinicas(id) ON DELETE CASCADE;


--
-- TOC entry 5066 (class 2606 OID 20425)
-- Name: sesiones_clinicas sesiones_clinicas_psicologo_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sesiones_clinicas
    ADD CONSTRAINT sesiones_clinicas_psicologo_id_foreign FOREIGN KEY (psicologo_id) REFERENCES public.psicologos(id) ON DELETE RESTRICT;


-- Completed on 2026-12-11 03:59:53

--
-- PostgreSQL database dump complete
--

\unrestrict Xidnje9UnUbHmdNN4Yd13ezNmdYpq3ecenG7vkatgCeQVn6DcwOlLQAwcYglTbn

