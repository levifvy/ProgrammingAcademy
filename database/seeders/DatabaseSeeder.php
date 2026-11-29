<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Game;
use App\Models\Payment;
use App\Models\Player;
use App\Models\Result;
use App\Models\Team;
use App\Models\User;
use App\Models\UserViewSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data is only loaded into an empty database, so running this on every
     * container start never resets passwords, payments or edited content.
     */
    public function run(): void
    {
        if (User::query()->exists() || Category::query()->exists()) {
            $this->command?->info('La base de datos ya contiene datos: se omiten los datos demo.');

            return;
        }

        // All or nothing: a partial seed would otherwise be skipped on the next start
        DB::transaction(fn () => $this->seedDemoData());
    }

    private function seedDemoData(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tensoracademy.ai'],
            [
                'name' => 'Levi Flores',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('tensor2026'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'estudiante@tensoracademy.ai'],
            [
                'name' => 'Lucía Fernández',
                'role' => User::ROLE_STUDENT,
                'password' => Hash::make('tensor2026'),
                'email_verified_at' => now(),
            ]
        );

        $proStudent = User::updateOrCreate(
            ['email' => 'pro@tensoracademy.ai'],
            [
                'name' => 'Mateo Rojas',
                'role' => User::ROLE_STUDENT,
                'password' => Hash::make('tensor2026'),
                'email_verified_at' => now(),
            ]
        );

        Payment::updateOrCreate(
            ['stripe_payment_intent_id' => 'pi_seed_pro_annual_2026'],
            [
                'uuid' => Str::uuid()->toString(),
                'user_id' => $proStudent->id,
                'course_id' => null,
                'customer_name' => 'Mateo Rojas',
                'customer_email' => 'pro@tensoracademy.ai',
                'plan' => 'annual',
                'item_name' => 'Tensor Academy Plan Pro Anual',
                'amount_cents' => 35000,
                'currency' => 'eur',
                'status' => 'succeeded',
                'stripe_mode' => 'simulator',
                'stripe_customer_id' => 'cus_seed_pro_2026',
                'stripe_checkout_session_id' => 'cs_seed_pro_annual_2026',
                'stripe_charge_id' => 'ch_seed_pro_annual_2026',
                'card_brand' => 'visa',
                'card_last4' => '4242',
                'paid_at' => now(),
            ]
        );

        UserViewSetting::syncDefaults();

        $categoriesData = [
            [
                'name' => 'Fundamentos de Machine Learning',
                'slug' => 'fundamentos-de-machine-learning',
                'description' => 'Domina regresión, clasificación, validación cruzada, árboles de decisión, ensemble methods y pipelines reproducibles con Scikit-Learn.',
                'icon' => 'cpu',
                'color' => 'indigo',
            ],
            [
                'name' => 'Deep Learning & Redes Neuronales',
                'slug' => 'deep-learning-redes-neuronales',
                'description' => 'Arquitecturas profundas con PyTorch: MLPs, CNNs, RNNs, Transformers, optimizadores modernos y entrenamiento distribuido en GPU.',
                'icon' => 'brain',
                'color' => 'violet',
            ],
            [
                'name' => 'NLP & Modelos de Lenguaje (LLMs)',
                'slug' => 'nlp-modelos-de-lenguaje-llms',
                'description' => 'Embeddings, fine-tuning con LoRA/QLoRA, RAG avanzado, agentes autónomos y evaluación de LLMs en producción.',
                'icon' => 'sparkles',
                'color' => 'cyan',
            ],
            [
                'name' => 'Computer Vision',
                'slug' => 'computer-vision',
                'description' => 'Detección de objetos, segmentación semántica, Vision Transformers (ViT), modelos de difusión y visión en tiempo real.',
                'icon' => 'eye',
                'color' => 'emerald',
            ],
            [
                'name' => 'MLOps & Ingeniería de IA',
                'slug' => 'mlops-ingenieria-de-ia',
                'description' => 'Despliegue de modelos a escala con Docker, Kubernetes, MLflow, CI/CD para ML, monitoreo de drift y serving de baja latencia.',
                'icon' => 'server',
                'color' => 'amber',
            ],
            [
                'name' => 'Ciencia de Datos & Estadística',
                'slug' => 'ciencia-de-datos-estadistica',
                'description' => 'Álgebra lineal aplicada, probabilidad bayesiana, inferencia causal, feature engineering y visualización analítica con Python.',
                'icon' => 'chart',
                'color' => 'rose',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $categoryCoverMap = [
            'fundamentos-de-machine-learning' => 'img/courses/machine-learning.jpg',
            'deep-learning-redes-neuronales' => 'img/courses/deep-learning.jpg',
            'nlp-modelos-de-lenguaje-llms' => 'img/courses/nlp-llms.jpg',
            'computer-vision' => 'img/courses/computer-vision.jpg',
            'mlops-ingenieria-de-ia' => 'img/courses/mlops.jpg',
            'ciencia-de-datos-estadistica' => 'img/courses/data-science.jpg',
        ];

        $defaultVideos = [
            'fundamentos-de-machine-learning' => 'https://www.youtube.com/embed/i_LwzRVP7bg',
            'deep-learning-redes-neuronales' => 'https://www.youtube.com/embed/V_xro1bcAuA',
            'nlp-modelos-de-lenguaje-llms' => 'https://www.youtube.com/embed/zjkBMFhNj_g',
            'computer-vision' => 'https://www.youtube.com/embed/oXlwWbU8l2o',
            'mlops-ingenieria-de-ia' => 'https://www.youtube.com/embed/06-AZXmwHjo',
            'ciencia-de-datos-estadistica' => 'https://www.youtube.com/embed/fNk_zzaMoSs',
        ];

        // 18 cursos: 3 por cada especialización (1 Beginner, 1 Intermediate, 1 Advanced) => 6 cursos por nivel
        $coursesData = [
            // 1. Fundamentos de Machine Learning (3 cursos)
            [
                'category' => 'fundamentos-de-machine-learning',
                'name' => 'Machine Learning Aplicado con Python y Scikit-Learn',
                'slug' => 'machine-learning-aplicado-python-scikit-learn',
                'description' => 'Construye modelos predictivos de principio a fin: limpieza de datos, ingeniería de características, regresión, clasificación y pipelines.',
                'syllabus' => "Módulo 1: Fundamentos del aprendizaje supervisado y flujo de datos\nMódulo 2: Regresión lineal, regularización Ridge/Lasso y métricas\nMódulo 3: Clasificación, SVM y Random Forest\nMódulo 4: Aprendizaje no supervisado: Clustering y PCA\nMódulo 5: Validación cruzada y pipelines en Scikit-Learn",
                'level' => 'Beginner',
                'duration_weeks' => 8,
                'hours' => 48,
                'instructor' => 'Levi Flores',
                'price' => 49.00,
                'tech_stack' => 'Python, Scikit-Learn, Pandas, NumPy',
                'video_url' => 'https://www.youtube.com/embed/i_LwzRVP7bg',
                'is_featured' => true,
                'students_count' => 420,
                'rating' => 4.95,
            ],
            [
                'category' => 'fundamentos-de-machine-learning',
                'name' => 'Series Temporales y Forecasting con Machine Learning',
                'slug' => 'series-temporales-forecasting-ml',
                'description' => 'Predice demanda, métricas financieras y telemetría combinando modelos estadísticos, LightGBM y arquitecturas Transformer temporales.',
                'syllabus' => "Módulo 1: Estacionalidad, tendencia y descomposición temporal\nMódulo 2: ARIMA, Prophet y validación temporal sin data leakage\nMódulo 3: Feature Engineering temporal para Gradient Boosting\nMódulo 4: Deep Forecasting con N-BEATS y PatchTST",
                'level' => 'Intermediate',
                'duration_weeks' => 6,
                'hours' => 38,
                'instructor' => 'Dra. Sofía Morales',
                'price' => 59.00,
                'tech_stack' => 'Python, Statsmodels, LightGBM, PyTorch Forecasting',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 230,
                'rating' => 4.89,
            ],
            [
                'category' => 'fundamentos-de-machine-learning',
                'name' => 'Ensemble Learning Avanzado, XGBoost y Explicabilidad (SHAP)',
                'slug' => 'ensemble-learning-avanzado-xgboost-shap',
                'description' => 'Domina técnicas ganadoras de competiciones tabulares: stacking, blending, optimización bayesiana con Optuna e interpretabilidad con SHAP.',
                'syllabus' => "Módulo 1: Teoría de Boosting: XGBoost, LightGBM y CatBoost\nMódulo 2: Optimización de hiperparámetros con Optuna y pruning\nMódulo 3: Stacking, Blending y calibración de probabilidades\nMódulo 4: Interpretabilidad global y local con SHAP y LIME",
                'level' => 'Advanced',
                'duration_weeks' => 7,
                'hours' => 44,
                'instructor' => 'Levi Flores',
                'price' => 75.00,
                'tech_stack' => 'XGBoost, LightGBM, CatBoost, Optuna, SHAP',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 190,
                'rating' => 4.93,
            ],

            // 2. Deep Learning & Redes Neuronales (3 cursos)
            [
                'category' => 'deep-learning-redes-neuronales',
                'name' => 'Introducción a Redes Neuronales y Tensores con PyTorch',
                'slug' => 'introduccion-redes-neuronales-tensores-pytorch',
                'description' => 'Da tus primeros pasos en Deep Learning construyendo perceptrones multicapa, entendiendo funciones de pérdida y entrenamiento paso a paso.',
                'syllabus' => "Módulo 1: Tensores, broadcasting y operaciones en GPU\nMódulo 2: Autograd y descenso de gradiente paso a paso\nMódulo 3: Perceptrones multicapa (MLP) y funciones de activación\nMódulo 4: Regularización, Dropout y diagnóstico de overfitting",
                'level' => 'Beginner',
                'duration_weeks' => 6,
                'hours' => 36,
                'instructor' => 'Levi Flores',
                'price' => 45.00,
                'tech_stack' => 'Python, PyTorch, NumPy, Matplotlib',
                'video_url' => 'https://www.youtube.com/embed/V_xro1bcAuA',
                'is_featured' => false,
                'students_count' => 340,
                'rating' => 4.92,
            ],
            [
                'category' => 'deep-learning-redes-neuronales',
                'name' => 'Deep Learning desde Cero con PyTorch',
                'slug' => 'deep-learning-desde-cero-con-pytorch',
                'description' => 'Comprende autograd, backpropagation, arquitecturas convolucionales y Transformers implementando modelos reales en PyTorch con aceleración CUDA.',
                'syllabus' => "Módulo 1: Tensores, Autograd y descenso de gradiente\nMódulo 2: Redes Neuronales Profundas, BatchNorm y Dropout\nMódulo 3: CNNs modernas (ResNet, ConvNeXt) y Transfer Learning\nMódulo 4: Atención y arquitectura Transformer desde cero\nMódulo 5: Entrenamiento mixto FP16/BF16 y optimización en GPU",
                'level' => 'Intermediate',
                'duration_weeks' => 10,
                'hours' => 64,
                'instructor' => 'Levi Flores',
                'price' => 69.00,
                'tech_stack' => 'PyTorch, CUDA, Lightning, Weights & Biases',
                'video_url' => 'https://www.youtube.com/embed/V_xro1bcAuA',
                'is_featured' => true,
                'students_count' => 385,
                'rating' => 4.97,
            ],
            [
                'category' => 'deep-learning-redes-neuronales',
                'name' => 'Reinforcement Learning & Agentes Autónomos',
                'slug' => 'reinforcement-learning-agentes-autonomos',
                'description' => 'Entrena agentes capaces de tomar decisiones óptimas mediante Q-Learning, PPO, Policy Gradients y RLHF aplicado a modelos modernos.',
                'syllabus' => "Módulo 1: Procesos de Decisión de Markov (MDPs) y Programación Dinámica\nMódulo 2: Deep Q-Networks (DQN) y Experience Replay\nMódulo 3: Policy Gradients, Actor-Critic y PPO\nMódulo 4: RLHF y DPO para alineamiento de LLMs",
                'level' => 'Advanced',
                'duration_weeks' => 8,
                'hours' => 48,
                'instructor' => 'Levi Flores',
                'price' => 85.00,
                'tech_stack' => 'PyTorch, Gymnasium, Stable-Baselines3, TRL',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 195,
                'rating' => 4.91,
            ],

            // 3. NLP & Modelos de Lenguaje (LLMs) (3 cursos)
            [
                'category' => 'nlp-modelos-de-lenguaje-llms',
                'name' => 'Fundamentos de Procesamiento de Lenguaje Natural (NLP)',
                'slug' => 'fundamentos-procesamiento-lenguaje-natural-nlp',
                'description' => 'Aprende tokenización, TF-IDF, Word Embeddings, análisis de sentimiento y clasificación de texto con Python y HuggingFace.',
                'syllabus' => "Módulo 1: Preprocesamiento de texto, BPE y tokenizadores modernos\nMódulo 2: Representaciones vectoriales: TF-IDF, Word2Vec y FastText\nMódulo 3: Clasificación de textos y extracción de entidades (NER)\nMódulo 4: Uso de pipelines de HuggingFace Transformers",
                'level' => 'Beginner',
                'duration_weeks' => 6,
                'hours' => 36,
                'instructor' => 'Dra. Elena Navarro',
                'price' => 49.00,
                'tech_stack' => 'Python, spaCy, HuggingFace, Scikit-Learn',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 290,
                'rating' => 4.90,
            ],
            [
                'category' => 'nlp-modelos-de-lenguaje-llms',
                'name' => 'Sistemas RAG, Embeddings y Búsqueda Semántica',
                'slug' => 'sistemas-rag-embeddings-busqueda-semantica',
                'description' => 'Construye aplicaciones de IA conectadas a tus datos: chunking inteligente, bases vectoriales, búsqueda híbrida y evaluación de fidelidad.',
                'syllabus' => "Módulo 1: Modelos de Embeddings densos y dispersos\nMódulo 2: Bases de datos vectoriales (Qdrant, pgvector)\nMódulo 3: Retrieval híbrido, Reranking y Query Rewriting\nMódulo 4: Evaluación de RAG con métricas de contexto y respuesta",
                'level' => 'Intermediate',
                'duration_weeks' => 8,
                'hours' => 46,
                'instructor' => 'Dra. Elena Navarro',
                'price' => 69.00,
                'tech_stack' => 'Python, Qdrant, pgvector, HuggingFace, FastAPI',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 330,
                'rating' => 4.94,
            ],
            [
                'category' => 'nlp-modelos-de-lenguaje-llms',
                'name' => 'Ingeniería de LLMs, RAG y Fine-Tuning con LoRA',
                'slug' => 'ingenieria-llms-rag-fine-tuning-lora',
                'description' => 'Diseña sistemas de recuperación aumentada (RAG), ajusta modelos open-weight con LoRA/QLoRA y construye agentes de IA evaluables y seguros.',
                'syllabus' => "Módulo 1: Tokenización, Embeddings y bases de datos vectoriales\nMódulo 2: Arquitecturas RAG híbridas y reranking semántico\nMódulo 3: Fine-tuning eficiente con PEFT, LoRA y QLoRA\nMódulo 4: Agentes con Tool Calling y flujos estructurados\nMódulo 5: Evaluación automatizada, guardrails y latencia",
                'level' => 'Advanced',
                'duration_weeks' => 10,
                'hours' => 60,
                'instructor' => 'Dra. Elena Navarro',
                'price' => 89.00,
                'tech_stack' => 'HuggingFace, PyTorch, vLLM, Qdrant, LangGraph',
                'video_url' => 'https://www.youtube.com/embed/zjkBMFhNj_g',
                'is_featured' => true,
                'students_count' => 512,
                'rating' => 4.98,
            ],

            // 4. Computer Vision (3 cursos)
            [
                'category' => 'computer-vision',
                'name' => 'Introducción a Computer Vision con OpenCV y Python',
                'slug' => 'introduccion-computer-vision-opencv-python',
                'description' => 'Procesamiento digital de imágenes, filtros convolucionales, detección de bordes, transformaciones geométricas y clasificación visual inicial.',
                'syllabus' => "Módulo 1: Espacios de color, histogramas y filtros espaciales\nMódulo 2: Detección de bordes, contornos y características\nMódulo 3: Aumento de datos y pipelines de imágenes con Albumentations\nMódulo 4: Primera CNN para clasificación de imágenes en PyTorch",
                'level' => 'Beginner',
                'duration_weeks' => 6,
                'hours' => 34,
                'instructor' => 'Dr. Marcos Vidal',
                'price' => 45.00,
                'tech_stack' => 'Python, OpenCV, Albumentations, PyTorch',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 260,
                'rating' => 4.88,
            ],
            [
                'category' => 'computer-vision',
                'name' => 'Computer Vision Moderna: YOLO, ViT y Difusión',
                'slug' => 'computer-vision-moderna-yolo-vit-difusion',
                'description' => 'Implementa sistemas de detección en tiempo real, segmentación con SAM, Vision Transformers y generación de imágenes con modelos de difusión.',
                'syllabus' => "Módulo 1: Procesamiento de imágenes y aumento de datos con Albumentations\nMódulo 2: Detección de objetos en tiempo real con YOLO\nMódulo 3: Segmentación semántica e instancias (U-Net, SAM)\nMódulo 4: Vision Transformers (ViT) y modelos multimodales CLIP\nMódulo 5: Introducción a Diffusion Models y despliegue ONNX/TensorRT",
                'level' => 'Intermediate',
                'duration_weeks' => 9,
                'hours' => 54,
                'instructor' => 'Dr. Marcos Vidal',
                'price' => 75.00,
                'tech_stack' => 'PyTorch, OpenCV, Ultralytics, ONNX, TensorRT',
                'video_url' => 'https://www.youtube.com/embed/oXlwWbU8l2o',
                'is_featured' => true,
                'students_count' => 274,
                'rating' => 4.92,
            ],
            [
                'category' => 'computer-vision',
                'name' => 'Modelos Generativos Visuales, Diffusion y Visión 3D',
                'slug' => 'modelos-generativos-visuales-diffusion-vision-3d',
                'description' => 'Profundiza en Latent Diffusion, ControlNet, fine-tuning con DreamBooth/LoRA visual y reconstrucción neuronal 3D con Gaussian Splatting.',
                'syllabus' => "Módulo 1: Matemáticas de DDPM, DDIM y Flow Matching\nMódulo 2: Latent Diffusion Models y condicionamiento con ControlNet\nMódulo 3: Personalización de modelos visuales con LoRA y DreamBooth\nMódulo 4: NeRF y 3D Gaussian Splatting en tiempo real",
                'level' => 'Advanced',
                'duration_weeks' => 9,
                'hours' => 56,
                'instructor' => 'Dr. Marcos Vidal',
                'price' => 89.00,
                'tech_stack' => 'Diffusers, PyTorch, CUDA, ControlNet, ONNX',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 178,
                'rating' => 4.95,
            ],

            // 5. MLOps & Ingeniería de IA (3 cursos)
            [
                'category' => 'mlops-ingenieria-de-ia',
                'name' => 'Fundamentos de MLOps: Git, Docker y FastAPI para ML',
                'slug' => 'fundamentos-mlops-git-docker-fastapi',
                'description' => 'Empaqueta tus modelos de Machine Learning en APIs reproducibles con FastAPI, contenedores Docker y control de versiones de datasets.',
                'syllabus' => "Módulo 1: Estructura profesional de proyectos de Machine Learning\nMódulo 2: Creación de microservicios de inferencia con FastAPI y Pydantic\nMódulo 3: Contenerización eficiente con Docker multi-stage\nMódulo 4: Testing unitario e integración para modelos ML",
                'level' => 'Beginner',
                'duration_weeks' => 6,
                'hours' => 36,
                'instructor' => 'Carlos Mendoza',
                'price' => 49.00,
                'tech_stack' => 'Python, Docker, FastAPI, GitHub Actions, Pytest',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 285,
                'rating' => 4.91,
            ],
            [
                'category' => 'mlops-ingenieria-de-ia',
                'name' => 'Pipelines de Datos y Experiment Tracking con MLflow y Airflow',
                'slug' => 'pipelines-datos-experiment-tracking-mlflow-airflow',
                'description' => 'Orquesta entrenamientos automáticos, versiona datasets con DVC y centraliza métricas y artefactos con MLflow Model Registry.',
                'syllabus' => "Módulo 1: Versionado de datos y pipelines reproducibles con DVC\nMódulo 2: Experiment Tracking y Model Registry con MLflow\nMódulo 3: Orquestación de flujos de entrenamiento con Apache Airflow\nMódulo 4: Feature Stores y validación de datos con Great Expectations",
                'level' => 'Intermediate',
                'duration_weeks' => 7,
                'hours' => 44,
                'instructor' => 'Carlos Mendoza',
                'price' => 65.00,
                'tech_stack' => 'MLflow, Airflow, DVC, PostgreSQL, Docker',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 240,
                'rating' => 4.90,
            ],
            [
                'category' => 'mlops-ingenieria-de-ia',
                'name' => 'MLOps Profesional: De Notebook a Producción',
                'slug' => 'mlops-profesional-notebook-a-produccion',
                'description' => 'Automatiza el ciclo de vida de tus modelos de Machine Learning: versionado de datos, tracking de experimentos, Docker, Kubernetes y detección de data drift.',
                'syllabus' => "Módulo 1: Reproducibilidad, DVC y gestión de datasets\nMódulo 2: Experiment Tracking y Model Registry con MLflow\nMódulo 3: Serving de alto rendimiento con FastAPI, Triton y Docker\nMódulo 4: Pipelines CI/CD/CT automatizados para ML\nMódulo 5: Monitoreo de drift, latencia y alertas en producción",
                'level' => 'Advanced',
                'duration_weeks' => 8,
                'hours' => 50,
                'instructor' => 'Carlos Mendoza',
                'price' => 79.00,
                'tech_stack' => 'MLflow, Docker, Kubernetes, FastAPI, DVC, Prometheus',
                'video_url' => 'https://www.youtube.com/embed/06-AZXmwHjo',
                'is_featured' => true,
                'students_count' => 310,
                'rating' => 4.94,
            ],

            // 6. Ciencia de Datos & Estadística (3 cursos)
            [
                'category' => 'ciencia-de-datos-estadistica',
                'name' => 'Matemáticas y Estadística para Machine Learning',
                'slug' => 'matematicas-estadistica-machine-learning',
                'description' => 'Domina el álgebra lineal, cálculo multivariable, optimización convexa y probabilidad bayesiana que sustentan los algoritmos modernos de IA.',
                'syllabus' => "Módulo 1: Vectores, matrices, autovalores y descomposición SVD\nMódulo 2: Gradientes, Jacobianos, Hessianos y regla de la cadena\nMódulo 3: Distribuciones de probabilidad y máxima verosimilitud (MLE)\nMódulo 4: Estadística Bayesiana e inferencia variacional\nMódulo 5: Teoría de la información: entropía y divergencia KL",
                'level' => 'Beginner',
                'duration_weeks' => 6,
                'hours' => 36,
                'instructor' => 'Dra. Sofía Morales',
                'price' => 39.00,
                'tech_stack' => 'Python, NumPy, SciPy, SymPy, Matplotlib',
                'video_url' => 'https://www.youtube.com/embed/fNk_zzaMoSs',
                'is_featured' => true,
                'students_count' => 498,
                'rating' => 4.96,
            ],
            [
                'category' => 'ciencia-de-datos-estadistica',
                'name' => 'Análisis Exploratorio, Feature Engineering y Experimentación A/B',
                'slug' => 'analisis-exploratorio-feature-engineering-ab-testing',
                'description' => 'Diseña experimentos estadísticamente rigurosos, pruebas A/B, intervalos de confianza y variables predictivas de alto impacto.',
                'syllabus' => "Módulo 1: Análisis exploratorio avanzado con Polars y Pandas\nMódulo 2: Diseño de experimentos, poder estadístico y pruebas A/B\nMódulo 3: Ingeniería de características para datos tabulares y de texto\nMódulo 4: Visualización analítica y storytelling con datos",
                'level' => 'Intermediate',
                'duration_weeks' => 7,
                'hours' => 42,
                'instructor' => 'Dra. Sofía Morales',
                'price' => 55.00,
                'tech_stack' => 'Python, Polars, SciPy, Statsmodels, Plotly',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 275,
                'rating' => 4.91,
            ],
            [
                'category' => 'ciencia-de-datos-estadistica',
                'name' => 'Inferencia Causal y Modelado Bayesiano con PyMC',
                'slug' => 'inferencia-causal-modelado-bayesiano-pymc',
                'description' => 'Ve más allá de la correlación: grafos causales (DAGs), DoWhy, métodos cuasi-experimentales y muestreo MCMC con PyMC.',
                'syllabus' => "Módulo 1: Grafos causales (DAGs), confounders y do-calculus\nMódulo 2: Propensity Score Matching, Diff-in-Diff y Variables Instrumentales\nMódulo 3: Modelos jerárquicos bayesianos y MCMC con PyMC\nMódulo 4: Uplift Modeling y toma de decisiones bajo incertidumbre",
                'level' => 'Advanced',
                'duration_weeks' => 8,
                'hours' => 48,
                'instructor' => 'Dra. Sofía Morales',
                'price' => 82.00,
                'tech_stack' => 'Python, PyMC, DoWhy, EconML, ArviZ',
                'video_url' => null,
                'is_featured' => false,
                'students_count' => 165,
                'rating' => 4.95,
            ],
        ];

        $courses = [];
        foreach ($coursesData as $courseItem) {
            $categorySlug = $courseItem['category'];
            unset($courseItem['category']);
            $courseItem['category_id'] = $categories[$categorySlug]->id;
            $courseItem['image'] = $categoryCoverMap[$categorySlug];
            $courseItem['video_url'] = $courseItem['video_url'] ?: $defaultVideos[$categorySlug];

            $levelPrereq = match ($courseItem['level']) {
                'Beginner' => 'Nociones básicas de programación y lógica matemática.',
                'Intermediate' => 'Experiencia práctica con Python, NumPy y fundamentos de Machine Learning.',
                default => 'Sólida base en Python, cálculo/álgebra lineal y entrenamiento de modelos en GPU.',
            };

            $courseItem['summary'] = $courseItem['description'] . " Programa de {$courseItem['duration_weeks']} semanas ({$courseItem['hours']}h prácticas) dirigido por {$courseItem['instructor']} con stack {$courseItem['tech_stack']}.";
            $courseItem['prerequisites'] = $levelPrereq;
            $courseItem['learning_outcomes'] = implode("\n", [
                "Dominar los fundamentos teóricos y matemáticos de {$courseItem['name']}.",
                "Implementar pipelines completos y reproducibles utilizando {$courseItem['tech_stack']}.",
                'Evaluar modelos con métricas rigurosas, validación cruzada y control de sobreajuste.',
                'Desplegar un proyecto final evaluable listo para portafolio profesional.',
            ]);

            $modules = explode("\n", $courseItem['syllabus']);
            $firstModule = $modules[0] ?? 'Módulo 1: Fundamentos y arquitectura';
            $secondModule = $modules[1] ?? 'Módulo 2: Implementación práctica';

            $courseItem['detailed_content'] = <<<MD
## 1. Arquitectura y Fundamentos ({$firstModule})
En esta unidad inicial analizamos en profundidad la formulación matemática, el flujo de datos y las decisiones de arquitectura detrás de **{$courseItem['name']}**. Trabajarás directamente con datasets curados y métricas de referencia para diagnosticar sesgo, varianza y fugas de datos desde el primer experimento.

Puntos clave de estudio:
- Diseño de particiones reproducibles (Train / Validation / Test) sin *data leakage*.
- Selección de funciones de pérdida y métricas alineadas al objetivo real de negocio.
- Perfilado de rendimiento y complejidad computacional en CPU/GPU.

## 2. Laboratorio Práctico ({$secondModule})
Pasamos de la teoría al código con una implementación modular en **{$courseItem['tech_stack']}**:

```python
# Pipeline reproducible — {$courseItem['name']}
from dataclasses import dataclass
import numpy as np

@dataclass
class ExperimentConfig:
    seed: int = 42
    learning_rate: float = 3e-4
    batch_size: int = 64

def evaluate_predictions(y_true: np.ndarray, y_pred: np.ndarray) -> dict:
    rmse = float(np.sqrt(np.mean((y_true - y_pred) ** 2)))
    mae = float(np.mean(np.abs(y_true - y_pred)))
    return {"rmse": round(rmse, 4), "mae": round(mae, 4)}
```

## 3. Optimización, Benchmark y Proyecto Final
En la fase final del curso compararás tu modelo base frente a arquitecturas avanzadas de **{$courseItem['instructor']}**, registrarás experimentos reproducibles y prepararás el artefacto final para evaluación en los benchmarks de Tensor Academy.

Checklist del proyecto entregable:
1. Notebook documentado con análisis exploratorio y justificación de hiperparámetros.
2. Script reproducible de entrenamiento e inferencia con semilla fija.
3. Reporte de métricas finales, latencia y análisis de errores.
MD;

            $courseItem['lab_resources'] = implode("\n", [
                "Notebook 01 — Fundamentos y baseline reproducible ({$courseItem['slug']}-01.ipynb)",
                "Notebook 02 — Entrenamiento, ajuste de hiperparámetros y evaluación ({$courseItem['slug']}-02.ipynb)",
                "Dataset oficial Tensor Academy & Script de Benchmark ({$courseItem['slug']}-dataset.parquet)",
                'Plantilla de proyecto final y guía de despliegue en producción (README + Dockerfile)',
            ]);

            $courses[$courseItem['slug']] = Course::updateOrCreate(
                ['slug' => $courseItem['slug']],
                $courseItem
            );
        }

        // 2 equipos por cada especialización (12 equipos en total)
        $teamsData = [
            // Fundamentos de ML
            [
                'name' => 'Scikit-Boosters',
                'slug' => 'scikit-boosters',
                'category_id' => $categories['fundamentos-de-machine-learning']->id,
                'description' => 'Equipo centrado en modelos tabulares, XGBoost y pipelines de validación cruzada.',
                'models_submitted' => 18,
                'challenges_won' => 6,
                'accuracy_avg' => 92.10,
                'match_results' => 8,
                'score' => 845,
            ],
            [
                'name' => 'Random Forest Collective',
                'slug' => 'random-forest-collective',
                'category_id' => $categories['fundamentos-de-machine-learning']->id,
                'description' => 'Especialistas en ensemble methods, feature engineering y forecasting temporal.',
                'models_submitted' => 14,
                'challenges_won' => 4,
                'accuracy_avg' => 90.40,
                'match_results' => 6,
                'score' => 770,
            ],
            // Deep Learning
            [
                'name' => 'Gradient Descent Lab',
                'slug' => 'gradient-descent-lab',
                'category_id' => $categories['deep-learning-redes-neuronales']->id,
                'description' => 'Equipo especializado en arquitecturas eficientes de Deep Learning, cuantización y optimización en GPU.',
                'models_submitted' => 24,
                'challenges_won' => 9,
                'accuracy_avg' => 94.80,
                'match_results' => 12,
                'score' => 980,
            ],
            [
                'name' => 'Backprop Syndicate',
                'slug' => 'backprop-syndicate',
                'category_id' => $categories['deep-learning-redes-neuronales']->id,
                'description' => 'Investigadores en Reinforcement Learning, arquitecturas residuales y entrenamiento distribuido.',
                'models_submitted' => 17,
                'challenges_won' => 5,
                'accuracy_avg' => 91.95,
                'match_results' => 7,
                'score' => 835,
            ],
            // NLP & LLMs
            [
                'name' => 'Tokenizers United',
                'slug' => 'tokenizers-united',
                'category_id' => $categories['nlp-modelos-de-lenguaje-llms']->id,
                'description' => 'Investigadores enfocados en RAG de alta precisión, fine-tuning multilingüe y benchmarks de razonamiento.',
                'models_submitted' => 19,
                'challenges_won' => 7,
                'accuracy_avg' => 93.40,
                'match_results' => 10,
                'score' => 915,
            ],
            [
                'name' => 'Attention Heads Guild',
                'slug' => 'attention-heads-guild',
                'category_id' => $categories['nlp-modelos-de-lenguaje-llms']->id,
                'description' => 'Equipo orientado a agentes autónomos, evaluación de LLMs y optimización de contexto largo.',
                'models_submitted' => 15,
                'challenges_won' => 5,
                'accuracy_avg' => 91.80,
                'match_results' => 7,
                'score' => 825,
            ],
            // Computer Vision
            [
                'name' => 'Vision Transformers Squad',
                'slug' => 'vision-transformers-squad',
                'category_id' => $categories['computer-vision']->id,
                'description' => 'Especialistas en detección de objetos en tiempo real, segmentación médica y despliegue edge.',
                'models_submitted' => 21,
                'challenges_won' => 6,
                'accuracy_avg' => 92.65,
                'match_results' => 9,
                'score' => 870,
            ],
            [
                'name' => 'Latent Diffusion Crew',
                'slug' => 'latent-diffusion-crew',
                'category_id' => $categories['computer-vision']->id,
                'description' => 'Laboratorio dedicado a modelos generativos visuales, ControlNet y visión 3D.',
                'models_submitted' => 16,
                'challenges_won' => 4,
                'accuracy_avg' => 91.10,
                'match_results' => 6,
                'score' => 805,
            ],
            // MLOps
            [
                'name' => 'KubeML Ops',
                'slug' => 'kubeml-ops',
                'category_id' => $categories['mlops-ingenieria-de-ia']->id,
                'description' => 'Ingenieros dedicados a serving de ultra baja latencia, autoscaling de GPUs y observabilidad de modelos.',
                'models_submitted' => 15,
                'challenges_won' => 4,
                'accuracy_avg' => 90.50,
                'match_results' => 6,
                'score' => 790,
            ],
            [
                'name' => 'Drift Watchers',
                'slug' => 'drift-watchers',
                'category_id' => $categories['mlops-ingenieria-de-ia']->id,
                'description' => 'Especialistas en CI/CD para ML, MLflow, feature stores y monitoreo continuo en producción.',
                'models_submitted' => 13,
                'challenges_won' => 3,
                'accuracy_avg' => 89.90,
                'match_results' => 5,
                'score' => 755,
            ],
            // Ciencia de Datos
            [
                'name' => 'Bayesian Minds',
                'slug' => 'bayesian-minds',
                'category_id' => $categories['ciencia-de-datos-estadistica']->id,
                'description' => 'Equipo centrado en modelado probabilístico, inferencia causal y competencias tabulares de alta precisión.',
                'models_submitted' => 16,
                'challenges_won' => 5,
                'accuracy_avg' => 91.20,
                'match_results' => 7,
                'score' => 820,
            ],
            [
                'name' => 'Causal Graphers',
                'slug' => 'causal-graphers',
                'category_id' => $categories['ciencia-de-datos-estadistica']->id,
                'description' => 'Analistas cuantitativos enfocados en experimentación A/B, uplift modeling y estadística computacional.',
                'models_submitted' => 12,
                'challenges_won' => 3,
                'accuracy_avg' => 89.60,
                'match_results' => 5,
                'score' => 745,
            ],
        ];

        $teams = [];
        foreach ($teamsData as $t) {
            $teams[$t['slug']] = Team::updateOrCreate(['slug' => $t['slug']], $t);
        }

        $playersData = [
            [
                'name' => 'Lucía',
                'last_name' => 'Fernández',
                'email' => 'estudiante@tensoracademy.ai',
                'age' => 24,
                'image' => 'img/students/lucia.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-001',
                'team_id' => $teams['gradient-descent-lab']->id,
                'course_id' => $courses['deep-learning-desde-cero-con-pytorch']->id,
            ],
            [
                'name' => 'Mateo',
                'last_name' => 'Rojas',
                'email' => 'pro@tensoracademy.ai',
                'age' => 27,
                'image' => 'img/students/mateo.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-002',
                'team_id' => $teams['tokenizers-united']->id,
                'course_id' => $courses['ingenieria-llms-rag-fine-tuning-lora']->id,
            ],
            [
                'name' => 'Valeria',
                'last_name' => 'Castro',
                'email' => 'valeria.castro@tensoracademy.ai',
                'age' => 22,
                'image' => 'img/students/valeria.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-003',
                'team_id' => $teams['vision-transformers-squad']->id,
                'course_id' => $courses['computer-vision-moderna-yolo-vit-difusion']->id,
            ],
            [
                'name' => 'Diego',
                'last_name' => 'Herrera',
                'email' => 'diego.herrera@tensoracademy.ai',
                'age' => 29,
                'image' => 'img/students/diego.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-004',
                'team_id' => $teams['kubeml-ops']->id,
                'course_id' => $courses['mlops-profesional-notebook-a-produccion']->id,
            ],
            [
                'name' => 'Camila',
                'last_name' => 'Vega',
                'email' => 'camila.vega@tensoracademy.ai',
                'age' => 25,
                'image' => 'img/students/camila.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-005',
                'team_id' => $teams['bayesian-minds']->id,
                'course_id' => $courses['machine-learning-aplicado-python-scikit-learn']->id,
            ],
            [
                'name' => 'Andrés',
                'last_name' => 'Navarro',
                'email' => 'andres.navarro@tensoracademy.ai',
                'age' => 26,
                'image' => 'img/students/andres.jpg',
                'position' => 'student',
                'nif' => 'TA-2026-006',
                'team_id' => $teams['scikit-boosters']->id,
                'course_id' => $courses['ensemble-learning-avanzado-xgboost-shap']->id,
            ],
        ];

        foreach ($playersData as $p) {
            Player::updateOrCreate(['nif' => $p['nif']], $p);
        }

        // 2 competiciones por cada especialización (12 competiciones)
        if (Game::count() === 0) {
            $gamesData = [
                ['Tabular Churn Prediction Cup', 'fundamentos-de-machine-learning', 'scikit-boosters', 'random-forest-collective', 'TelcoChurn-1M', 'ROC-AUC', 'Scikit-Boosters', now()->subDays(10)],
                ['Energy Demand Forecasting Arena', 'fundamentos-de-machine-learning', 'random-forest-collective', 'scikit-boosters', 'EuroGrid-2026', 'RMSE', 'Pending', now()->addDays(5)],

                ['Neural Architecture Efficiency Challenge', 'deep-learning-redes-neuronales', 'gradient-descent-lab', 'backprop-syndicate', 'ImageNet-Subset-100k', 'Top-1 Accuracy', 'Gradient Descent Lab', now()->subDays(8)],
                ['Autonomous RL Control Benchmark', 'deep-learning-redes-neuronales', 'backprop-syndicate', 'gradient-descent-lab', 'GymRobotics-v4', 'Mean Reward', 'Pending', now()->addDays(7)],

                ['LLM Reasoning & RAG Benchmark', 'nlp-modelos-de-lenguaje-llms', 'tokenizers-united', 'attention-heads-guild', 'OpenQA-ES-EN v3', 'Exact Match & Faithfulness', 'Tokenizers United', now()->subDays(4)],
                ['Multilingual Tool-Calling Arena', 'nlp-modelos-de-lenguaje-llms', 'attention-heads-guild', 'tokenizers-united', 'AgentBench-2026', 'Task Success Rate', 'Pending', now()->addDays(6)],

                ['Tensor Challenge: Medical Image Segmentation', 'computer-vision', 'vision-transformers-squad', 'latent-diffusion-crew', 'MedSeg-2026 (120k scans)', 'Dice / F1-Score', 'Vision Transformers Squad', now()->subDays(5)],
                ['Real-Time Edge Object Detection', 'computer-vision', 'latent-diffusion-crew', 'vision-transformers-squad', 'UrbanDrive-4K', 'mAP@50', 'Pending', now()->addDays(9)],

                ['Low-Latency Inference Arena', 'mlops-ingenieria-de-ia', 'kubeml-ops', 'drift-watchers', 'Streaming Telemetry 10M', 'P99 Latency (ms)', 'KubeML Ops', now()->subDays(3)],
                ['Zero-Downtime Model Rollout Cup', 'mlops-ingenieria-de-ia', 'drift-watchers', 'kubeml-ops', 'ProdTraffic-Replay', 'Availability & Drift', 'Pending', now()->addDays(8)],

                ['Causal Uplift & Pricing Challenge', 'ciencia-de-datos-estadistica', 'bayesian-minds', 'causal-graphers', 'RetailCausal-500k', 'Qini Coefficient', 'Bayesian Minds', now()->subDays(6)],
                ['Bayesian Time-Series Uncertainty Cup', 'ciencia-de-datos-estadistica', 'causal-graphers', 'bayesian-minds', 'ClimateSensor-EU', 'CRPS', 'Pending', now()->addDays(10)],
            ];

            foreach ($gamesData as [$title, $catSlug, $t1, $t2, $dataset, $metric, $winner, $date]) {
                Game::create([
                    'title' => $title,
                    'category_id' => $categories[$catSlug]->id,
                    'team1_id' => $teams[$t1]->id,
                    'team2_id' => $teams[$t2]->id,
                    'dataset_name' => $dataset,
                    'metric' => $metric,
                    'game_winner' => $winner,
                    'game_date' => $date,
                ]);
            }
        }

        if (Result::count() === 0) {
            foreach ($teams as $team) {
                Result::create([
                    'category_id' => $team->category_id,
                    'team_id' => $team->id,
                    'accuracy' => $team->accuracy_avg,
                    'f1_score' => round($team->accuracy_avg - 0.6, 2),
                    'latency_ms' => rand(12, 48),
                    'match_results' => $team->match_results,
                    'score' => $team->score,
                ]);
            }
        }

        if (Enrollment::count() === 0) {
            Enrollment::create([
                'user_id' => $proStudent->id,
                'course_id' => $courses['deep-learning-desde-cero-con-pytorch']->id,
                'student_name' => 'Mateo Rojas',
                'student_email' => 'pro@tensoracademy.ai',
                'plan' => 'annual',
                'status' => 'active',
            ]);
        }
    }
}
