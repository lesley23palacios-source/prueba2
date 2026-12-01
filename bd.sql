CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    fecha DATE NOT NULL, -- Fecha de registro de la consulta
    fecha_nacimiento DATE NOT NULL,
    genero VARCHAR (50),
    edad_actual INT,
    papa VARCHAR(150),
    fecha_pa DATE NOT NULL,
    telefono_pa VARCHAR (20),
    correo VARCHAR (40),
    ocupacion VARCHAR (50),
    mama VARCHAR(150),
    fecha_ma DATE NOT NULL,
    telefono VARCHAR(20),
    correo_ma VARCHAR (40),
    ocupacion_ma VARCHAR (50), 
    domicilio VARCHAR(255),
    AGO VARCHAR(50),
    G INT, -- Gestaciones
    P INT, -- Partos
    A INT, -- Abortos
    C INT, -- Cesáreas
    consultas_embarazo VARCHAR(100),
    inicio_vitaminas VARCHAR(100),
    usg VARCHAR(100),
    tt TINYINT(1), -- Tétanos Toxóide
    influenza TINYINT (1),
    covid TINYINT (1),
    usr TINYINT (1),
    amenaza_aborto VARCHAR(100),
    infecciones_vaginales VARCHAR(100),
    amenaza_parto VARCHAR(100),
    infecciones_urinarias VARCHAR(100),
    otros TEXT,
    nace_privado TINYINT(1),
    nace_institucional TINYINT(1),
    cual VARCHAR(150),
    cesaria TINYINT(1),
    parto TINYINT(1),
    porque VARCHAR(150),
    llora_respira VARCHAR(100),
    peso DECIMAL(5,3),
    talla DECIMAL(5,2),
    apgar VARCHAR(20),
    onfalorexis VARCHAR(100),
    observaciones TEXT
    t_metabolico BOOLEAN,
    t_cardiaco BOOLEAN,
    t_oftanmologico BOOLEAN,
    t_cadera BOOLEAN,
    t_auditivo BOOLEAN
    t_testicular BOOLEAN
);

CREATE TABLE vacunas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    vacuna VARCHAR(50),
    fecha DATE,
    fecha_aplicacion DATE NULL,
    lote VARCHAR(100) NULL;
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
);

CREATE TABLE vacunas_aplicadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    vacuna VARCHAR(150) NOT NULL,
    dosis INT NOT NULL,
    fecha_aplicacion DATE NOT NULL,
    lote VARCHAR(100) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE desarrollo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT,
    seno_materno BOOLEAN,
    formula BOOLEAN,
    cual VARCHAR(150),
    reflujo VARCHAR (100),
    evacuaciones TEXT,
    ablactacion TEXT,
    dieta_actual TEXT,
    mirada_fija BOOLEAN,
    sonrisa_social BOOLEAN,
    sedestacion BOOLEAN,
    balbuceo BOOLEAN,
    gateo BOOLEAN,
    bipedestacion BOOLEAN,
    camina BOOLEAN,
    palabras TEXT,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','medico','recepcion') DEFAULT 'medico'
);

-- Tabla de antecedentes heredofamiliares (AHF)
CREATE TABLE antecedentes_familiares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    mama VARCHAR(255),
    papa VARCHAR(255),
    hermanos VARCHAR(255),
    abuelos_paternos VARCHAR(255),
    abuelos_maternos VARCHAR(255),
    tios VARCHAR(255),
    primos VARCHAR(255),
    muertes_jovenes VARCHAR(255),
    otros TEXT,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
);

-- Tabla de antecedentes personales patológicos (APP)

        CREATE TABLE antecedentes_personales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    fracturas VARCHAR(10),             -- Sí / No
    fracturas_donde VARCHAR(255),
    alergias VARCHAR(10),              -- Sí / No
    alergias_cuales VARCHAR(255),
    cirugias VARCHAR(10),              -- Sí / No
    cirugias_cuales VARCHAR(255),
    hospitalizaciones VARCHAR(10),     -- Sí / No
    hospitalizaciones_motivo VARCHAR(255),
    transfusiones VARCHAR(10),         -- Sí / No
    transfusiones_cuantas VARCHAR(50),
    exantematicas VARCHAR(10),         -- Sí / No
    exantematicas_cuantas VARCHAR(50),
    varicela VARCHAR(10),              -- Sí / No
    varicela_edad VARCHAR(50),
    combe VARCHAR(255),
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
);


-- Tabla de habitación y contexto
CREATE TABLE habitacion_contexto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    casa_propia VARCHAR(50),   -- Sí / No
    servicios VARCHAR(255),
    zoonosis VARCHAR(255),
    notas TEXT,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
);

CREATE TABLE logros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    edad VARCHAR(50),
    area VARCHAR(100),
    descripcion TEXT
);

CREATE TABLE logros_seleccionados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_logro INT,
    paciente_id INT,
    seleccionado TINYINT(1) DEFAULT 0,
    FOREIGN KEY (id_logro) REFERENCES logros(id)
);

CREATE TABLE notas_evolucion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    fecha DATE NOT NULL,
    edad VARCHAR(20),
    peso DECIMAL(5,3),
    talla DECIMAL(5,2),
    temperatura DECIMAL(4,1),
    saturacion DECIMAL(5,2),
    fc INT, -- Frecuencia cardiaca
    fr INT, -- Frecuencia respiratoria
    pc DECIMAL(5,2), -- Perímetro cefálico
    fa DECIMAL(5,2), -- Fontanela anterior u otro parámetro
    vacunacion TEXT,
    crecimiento TEXT,
    alimentacion TEXT,
    analisis TEXT,
    ef TEXT,
    plan TEXT,
    FOREIGN KEY (id_paciente) REFERENCES pacientes(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS crecimiento (

    id INT AUTO_INCREMENT PRIMARY KEY,

    id_paciente INT NOT NULL,

    fecha DATE NOT NULL,

    edad_meses DECIMAL(6,2) NOT NULL,

    peso DECIMAL(6,3) NULL,

    talla DECIMAL(6,2) NULL,

    perimetro_cefalico DECIMAL(6,2) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_paciente (
        id_paciente
    ),

    INDEX idx_fecha (
        fecha
    )

);

CREATE TABLE agenda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE

);

CREATE TABLE diagnosticos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL
);


