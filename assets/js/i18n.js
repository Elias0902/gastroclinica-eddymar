/* ============================================================
   i18n.js — Selector de idioma del sistema
   Idiomas: Español (base) / English / 中文 Chino / 普通话 Mandarín / 日本語 Japonés
   - Modal de selección (se abre desde el menú de perfil).
   - Traducción por diccionario sobre nodos de texto y atributos.
   - Persistencia en localStorage ('natys_lang').
   - Observa el DOM para traducir contenido dinámico (modales,
     DataTables, listas generadas por AJAX, etc.)
   ============================================================ */
(function () {
  'use strict';

  var LANG_KEY = 'natys_lang';

  // índice de columna en el diccionario: [en, zh, ja]
  // "mandarin" usa la misma columna que el chino (es el mismo idioma escrito)
  var IDX = { en: 0, zh: 1, mandarin: 1, ja: 2 };
  var VALID = ['es', 'en', 'zh', 'mandarin', 'ja'];

  // ──────────────────────────────────────────────
  // DICCIONARIO  "Español": [English, 中文, 日本語]
  // ──────────────────────────────────────────────
  var DICT = {
    // ===== Menú / módulos =====
    'Dashboard': ['Dashboard', '仪表板', 'ダッシュボード'],
    'Ecommerce': ['Ecommerce', '电子商城', 'オンラインストア'],
    'E-commerce': ['E-commerce', '电子商城', 'オンラインストア'],
    'Notificaciones': ['Notifications', '通知', '通知'],
    'Tasa Cambiaria': ['Exchange Rate', '汇率', '為替レート'],
    'Administración': ['Administration', '管理', '管理'],
    'Tipos de Clientes': ['Customer Types', '客户类型', '顧客タイプ'],
    'Clientes': ['Customers', '客户', '顧客'],
    'Categorías': ['Categories', '类别', 'カテゴリー'],
    'Productos': ['Products', '产品', '製品'],
    'Materias Primas': ['Raw Materials', '原材料', '原材料'],
    'Producciones': ['Production', '生产', '生産'],
    'Proveedores': ['Suppliers', '供应商', '仕入先'],
    'Facturación / Órdenes': ['Billing / Orders', '开票 / 订单', '請求 / 注文'],
    'Pedidos': ['Orders', '订单', '注文'],
    'Compras': ['Purchases', '采购', '仕入'],
    'Promociones': ['Promotions', '促销', 'プロモーション'],
    'Finanzas': ['Finance', '财务', '財務'],
    'Pagos': ['Payments', '付款', '支払い'],
    'Cuentas por Cobrar': ['Accounts Receivable', '应收账款', '売掛金'],
    'Cuentas por Pagar': ['Accounts Payable', '应付账款', '買掛金'],
    'Logística': ['Logistics', '物流', '物流'],
    'Entregas': ['Deliveries', '配送', '配送'],
    'Configuración': ['Settings', '设置', '設定'],
    'Roles y Permisos': ['Roles & Permissions', '角色与权限', '役割と権限'],
    'Usuarios': ['Users', '用户', 'ユーザー'],
    'Bitácora': ['Activity Log', '操作日志', '操作ログ'],
    'Documentos': ['Documents', '文档', 'ドキュメント'],
    'Reportes Generales': ['General Reports', '常规报表', '一般レポート'],
    'Reportes Estadísticos': ['Statistical Reports', '统计报表', '統計レポート'],
    'Ayuda': ['Help', '帮助', 'ヘルプ'],
    'Manual de Usuario': ['User Manual', '用户手册', 'ユーザーマニュアル'],
    'Seguridad': ['Security', '安全', 'セキュリティ'],
    'Respaldos': ['Backups', '备份', 'バックアップ'],
    'Menú de Módulos': ['Modules Menu', '模块菜单', 'モジュールメニュー'],
    'Mis Pedidos': ['My Orders', '我的订单', 'マイ注文'],
    'Historial de Entregas': ['Delivery History', '配送记录', '配送履歴'],
    'Mis Entregas': ['My Deliveries', '我的配送', 'マイ配送'],
    'Pedidos Asignados': ['Assigned Orders', '分配的订单', '割り当て注文'],
    'Directorio Clientes': ['Customer Directory', '客户名录', '顧客名簿'],
    'Mi Cuenta': ['My Account', '我的账户', 'マイアカウント'],

    // ===== Header / perfil =====
    'Mi Perfil': ['My Profile', '我的资料', 'マイプロフィール'],
    'Ver como': ['View as', '切换视角', '表示切替'],
    'Cerrar Sesión': ['Log Out', '退出登录', 'ログアウト'],
    'Idioma': ['Language', '语言', '言語'],
    'Mi Carrito': ['My Cart', '我的购物车', 'カート'],
    'Mi Carrito de Compras': ['My Shopping Cart', '我的购物车', 'ショッピングカート'],
    'Vaciar': ['Empty', '清空', '空にする'],
    'Tu carrito está vacío': ['Your cart is empty', '您的购物车是空的', 'カートは空です'],
    '¡Agrega algunos productos!': ['Add some products!', '快去添加商品吧！', '商品を追加しましょう！'],
    '¡Agrega algunos productos para continuar!': ['Add some products to continue!', '添加商品以继续！', '続行するには商品を追加してください！'],
    'Total:': ['Total:', '总计：', '合計：'],
    'Proceder al Pago': ['Proceed to Checkout', '去结算', 'レジに進む'],
    'Leer todas': ['Mark all read', '全部已读', 'すべて既読'],
    'No tienes notificaciones nuevas': ['You have no new notifications', '没有新通知', '新しい通知はありません'],
    'Ver todas las notificaciones': ['See all notifications', '查看全部通知', 'すべての通知を見る'],
    'Selecciona un rol para simular la vista del sistema:': ['Select a role to simulate the system view:', '选择一个角色以模拟系统视图：', 'システム表示をシミュレートする役割を選択：'],
    'Modo oscuro/claro': ['Dark/light mode', '深色/浅色模式', 'ダーク/ライトモード'],

    // ===== Modal de idioma =====
    'Seleccionar Idioma': ['Select Language', '选择语言', '言語を選択'],
    'Selecciona el idioma del sistema:': ['Choose the system language:', '请选择系统语言：', 'システムの言語を選択してください：'],
    'Español': ['Spanish', '西班牙语', 'スペイン語'],
    'Inglés': ['English', '英语', '英語'],
    'Chino': ['Chinese', '中文', '中国語'],
    'Mandarín': ['Mandarin', '普通话', '標準中国語'],
    'Japonés': ['Japanese', '日语', '日本語'],
    'Idioma base del sistema': ['System base language', '系统默认语言', 'システムの基本言語'],
    'Traducción automática': ['Automatic translation', '自动翻译', '自動翻訳'],

    // ===== Botones / acciones comunes =====
    'Guardar': ['Save', '保存', '保存'],
    'Cancelar': ['Cancel', '取消', 'キャンセル'],
    'Editar': ['Edit', '编辑', '編集'],
    'Eliminar': ['Delete', '删除', '削除'],
    'Agregar': ['Add', '添加', '追加'],
    'Registrar': ['Register', '登记', '登録'],
    'Modificar': ['Modify', '修改', '変更'],
    'Consultar': ['View', '查询', '照会'],
    'Buscar': ['Search', '搜索', '検索'],
    'Buscar:': ['Search:', '搜索：', '検索：'],
    'Cerrar': ['Close', '关闭', '閉じる'],
    'Aceptar': ['OK', '确定', 'OK'],
    'Volver': ['Back', '返回', '戻る'],
    'Ver Detalle': ['View Detail', '查看详情', '詳細を見る'],
    'Ver detalle': ['View detail', '查看详情', '詳細を見る'],
    'Detalle': ['Detail', '详情', '詳細'],
    'Acciones': ['Actions', '操作', '操作'],
    'Imprimir': ['Print', '打印', '印刷'],
    'Exportar': ['Export', '导出', 'エクスポート'],
    'Descargar': ['Download', '下载', 'ダウンロード'],
    'Generar PDF': ['Generate PDF', '生成 PDF', 'PDF作成'],
    'Exportar en PDF': ['Export to PDF', '导出 PDF', 'PDFへ出力'],
    'Ver Reportes': ['View Reports', '查看报表', 'レポートを見る'],
    'Ver estadísticas': ['View statistics', '查看统计', '統計を見る'],
    'Sí': ['Yes', '是', 'はい'],
    'Todos': ['All', '全部', 'すべて'],
    'Sí, eliminar': ['Yes, delete', '是，删除', 'はい、削除します'],
    'Sí, confirmar': ['Yes, confirm', '是，确认', 'はい、確認します'],
    'Sí, restaurar': ['Yes, restore', '是，恢复', 'はい、復元します'],

    // ===== Campos comunes =====
    'Nombre': ['Name', '名称', '名前'],
    'Apellido': ['Last Name', '姓氏', '姓'],
    'Descripción': ['Description', '描述', '説明'],
    'Precio': ['Price', '价格', '価格'],
    'Cantidad': ['Quantity', '数量', '数量'],
    'Categoría': ['Category', '类别', 'カテゴリー'],
    'Producto': ['Product', '产品', '製品'],
    'Cliente': ['Customer', '客户', '顧客'],
    'Usuario': ['User', '用户', 'ユーザー'],
    'Rol': ['Role', '角色', '役割'],
    'Correo': ['Email', '邮箱', 'メール'],
    'Contraseña': ['Password', '密码', 'パスワード'],
    'Fecha': ['Date', '日期', '日付'],
    'Estado': ['Status', '状态', '状態'],
    'Monto': ['Amount', '金额', '金額'],
    'Total': ['Total', '总计', '合計'],
    'Teléfono': ['Phone', '电话', '電話'],
    'Dirección': ['Address', '地址', '住所'],
    'Observaciones': ['Notes', '备注', '備考'],
    'Sector': ['Sector', '区域', '地区'],
    'Cajas': ['Boxes', '箱数', '箱数'],
    'Pedido': ['Order', '订单', '注文'],
    'Entrega': ['Delivery', '配送', '配送'],
    'Repartidor': ['Delivery Driver', '配送员', '配達員'],
    'Fecha Programada': ['Scheduled Date', '计划日期', '予定日'],
    'Fecha y Hora': ['Date & Time', '日期和时间', '日時'],
    'Número de Cajas': ['Number of Boxes', '箱数', '箱数'],

    // ===== Estados =====
    'Pendiente': ['Pending', '待处理', '保留中'],
    'Procesando': ['Processing', '处理中', '処理中'],
    'Enviado': ['Shipped', '已发货', '発送済み'],
    'Entregado': ['Delivered', '已送达', '配達済み'],
    'Cancelado': ['Cancelled', '已取消', 'キャンセル済み'],
    'En Ruta': ['On Route', '配送中', '配送中'],
    'En ruta': ['On route', '配送中', '配送中'],
    'Por entregar': ['To deliver', '待配送', '配達待ち'],
    'Entregados': ['Delivered', '已送达', '配達済み'],
    'Cancelados': ['Cancelled', '已取消', 'キャンセル済み'],
    'Activo': ['Active', '启用', '有効'],
    'Inactivo': ['Inactive', '停用', '無効'],
    'Estado Inicial': ['Initial Status', '初始状态', '初期状態'],

    // ===== Módulo Entregas =====
    'Gestión de Entregas': ['Delivery Management', '配送管理', '配送管理'],
    'Consulta de Entregas': ['Delivery List', '配送查询', '配送一覧'],
    'Registrar Entrega': ['Register Delivery', '登记配送', '配送登録'],
    'Programar Nueva Entrega': ['Schedule New Delivery', '安排新配送', '新規配送の予約'],
    'Programar Entrega': ['Schedule Delivery', '安排配送', '配送を予約'],
    'Agregar Pedido': ['Add Order', '添加订单', '注文を追加'],
    'Modificar Entrega': ['Edit Delivery', '修改配送', '配送を変更'],
    'Detalle de Entrega': ['Delivery Detail', '配送详情', '配送詳細'],
    'Motivo de Cancelación': ['Cancellation Reason', '取消原因', 'キャンセル理由'],
    'Sin sector': ['No sector', '无区域', '地区なし'],
    'No hay entregas registradas': ['No deliveries registered', '暂无配送记录', '配送記録がありません'],
    'No hay pedidos agregados. Seleccione sector, cliente, pedido y presione "Agregar Pedido".': ['No orders added. Select sector, customer, order and press "Add Order".', '尚未添加订单。请选择区域、客户、订单，然后点击“添加订单”。', '注文が追加されていません。地区、顧客、注文を選択して「注文を追加」を押してください。'],
    'Ocupado': ['Occupied', '已占用', '使用中'],
    'Libre': ['Free', '空闲', '空き'],
    'CABINA': ['CAB', '驾驶室', '運転席'],
    'CAMIÓN': ['TRUCK', '卡车', 'トラック'],
    'Norte': ['North', '北区', '北区'],
    'Sur': ['South', '南区', '南区'],
    'Este': ['East', '东区', '東区'],
    'Oeste': ['West', '西区', '西区'],
    'Reportes de Sistema': ['System Reports', '系统报表', 'システムレポート'],
    'Reporte Estadístico': ['Statistical Report', '统计报表', '統計レポート'],
    'Estadísticas de entregas': ['Delivery statistics', '配送统计', '配送統計'],
    'Estado de Entrega': ['Delivery Status', '配送状态', '配送状態'],
    'Seleccione una opción': ['Select an option', '请选择', '選択してください'],
    'Seleccione...': ['Select...', '请选择...', '選択...'],
    'Seleccione un sector...': ['Select a sector...', '选择区域...', '地区を選択...'],
    'Seleccione un cliente...': ['Select a customer...', '选择客户...', '顧客を選択...'],
    'Seleccione un pedido...': ['Select an order...', '选择订单...', '注文を選択...'],
    'Primero sector...': ['Sector first...', '先选区域...', 'まず地区...'],
    'Primero cliente...': ['Customer first...', '先选客户...', 'まず顧客...'],
    'Primero seleccione un sector...': ['First select a sector...', '请先选择区域...', 'まず地区を選択してください...'],
    'Primero seleccione un cliente...': ['First select a customer...', '请先选择客户...', 'まず顧客を選択してください...'],
    'Cargando clientes...': ['Loading customers...', '正在加载客户...', '顧客を読み込み中...'],
    'Cargando pedidos...': ['Loading orders...', '正在加载订单...', '注文を読み込み中...'],
    'Cargando...': ['Loading...', '加载中...', '読み込み中...'],

    // ===== DataTables =====
    'Mostrar': ['Show', '显示', '表示'],
    'registros': ['entries', '条记录', '件'],
    'Siguiente': ['Next', '下一页', '次へ'],
    'Anterior': ['Previous', '上一页', '前へ'],
    'No se encontraron resultados': ['No matching records found', '未找到匹配记录', '該当するレコードがありません'],
    'Ningún dato disponible en esta tabla': ['No data available in table', '表中无可用数据', 'データがありません'],

    // ===== Login / Registro =====
    'Iniciar sesión': ['Log in', '登录', 'ログイン'],
    'Registrarse': ['Sign up', '注册', '新規登録'],
    'Bienvenido': ['Welcome', '欢迎', 'ようこそ'],
    'Dra. Eddymar Pérez Martos': ['Dr. Eddymar Pérez Martos', '艾迪玛尔·佩雷斯·马托斯医生', 'エディマール・ペレス・マルトス医師'],
    'Sistema integral de gestión clínica.': ['Comprehensive clinical management system.', '综合临床管理系统。', '包括的なクリニック管理システム。'],
    'Agenda y seguimiento de citas': ['Appointment scheduling and follow-up', '预约安排与随访', '予約とフォローアップ'],
    'Gestión y fichas de pacientes': ['Patient management and records', '患者管理与档案', '患者管理とカルテ'],
    'Historial y atención médica': ['Medical history and care', '病史与医疗服务', '診療履歴と医療ケア'],
    'Acceso seguro y protegido': ['Secure and protected access', '安全保护的访问', '安全で保護されたアクセス'],
    'Ingresa tus credenciales para continuar': ['Enter your credentials to continue', '请输入您的凭据以继续', '続行するには資格情報を入力してください'],
    'Entrar como Super Admin': ['Enter as Super Admin', '以超级管理员登录', 'スーパー管理者として入る'],
    'Entrar como Elias': ['Enter as Elias', '以 Elias 登录', 'Elias として入る'],
    '¿Olvidaste tu contraseña?': ['Forgot your password?', '忘记密码？', 'パスワードをお忘れですか？'],
    'o continúa con': ['or continue with', '或继续使用', 'または次で続行'],
    'Iniciar sesión con Google': ['Sign in with Google', '使用 Google 登录', 'Google でログイン'],
    'Crear cuenta': ['Create account', '创建账户', 'アカウント作成'],
    'Regístrate como cliente para hacer pedidos': ['Sign up as a customer to place orders', '注册为客户以下订单', '注文するには顧客として登録してください'],
    'Cuenta': ['Account', '账户', 'アカウント'],
    'Datos': ['Details', '资料', 'データ'],
    'El usuario se genera automáticamente desde el correo.': ['The username is generated automatically from the email.', '用户名将根据邮箱自动生成。', 'ユーザー名はメールから自動生成されます。'],
    'Correo electrónico': ['Email address', '电子邮箱', 'メールアドレス'],
    'Confirmar contraseña': ['Confirm password', '确认密码', 'パスワード確認'],
    'Repite tu contraseña': ['Repeat your password', '再次输入密码', 'パスワードを再入力'],
    'Mín. 6 chars, 1 mayúscula y 1 punto. Ej:': ['Min. 6 chars, 1 uppercase and 1 period. E.g.:', '至少6个字符，含1个大写字母和1个句点。例：', '最低6文字、大文字1つとピリオド1つ。例：'],
    'Siguiente': ['Next', '下一步', '次へ'],
    'RIF / Cédula *': ['RIF / ID Number *', 'RIF / 证件号 *', 'RIF / 身分証番号 *'],
    'Nombre completo *': ['Full name *', '全名 *', '氏名 *'],
    'Tipo de cliente': ['Customer type', '客户类型', '顧客タイプ'],
    'Teléfono *': ['Phone *', '电话 *', '電話 *'],
    'Dirección *': ['Address *', '地址 *', '住所 *'],
    'Calle, Sector, Ciudad': ['Street, Sector, City', '街道、区域、城市', '通り、地区、市'],
    '-- Sin tipo (opcional) --': ['-- No type (optional) --', '-- 无类型（可选）--', '-- タイプなし（任意）--'],
    'Imagen de perfil': ['Profile picture', '头像', 'プロフィール画像'],
    '(opcional)': ['(optional)', '（可选）', '（任意）'],
    'Formato: 0412XXXXXXX (11 dígitos)': ['Format: 0412XXXXXXX (11 digits)', '格式：0412XXXXXXX（11位数字）', '形式：0412XXXXXXX（11桁）'],
    '¿Ya tienes cuenta?': ['Already have an account?', '已有账户？', 'すでにアカウントをお持ちですか？'],
    'Natys — Sistema de Gestión': ['Natys — Management System', 'Natys — 管理系统', 'Natys — 管理システム'],
    'Sistema integral de gestión de pedidos,': ['Comprehensive system for orders,', '订单、生产和配送的', '注文・生産・配送を統合管理する'],
    'producción y entregas.': ['production and deliveries.', '一体化管理系统。', 'システムです。'],
    'Realiza y sigue tus pedidos': ['Place and track your orders', '下单并跟踪订单', '注文の作成と追跡'],
    'Seguimiento de entregas': ['Delivery tracking', '配送跟踪', '配送の追跡'],
    'Cuenta protegida y verificada': ['Protected and verified account', '账户安全且经过验证', '保護・確認済みアカウント'],
    'Notificaciones por correo': ['Email notifications', '邮件通知', 'メール通知'],
    'Ir al inicio': ['Go to home', '回到首页', 'ホームへ'],
    'Conectando con Google': ['Connecting to Google', '正在连接 Google', 'Google に接続中'],
    'Completa el inicio de sesión en la ventana que se abrió.': ['Complete the sign-in in the window that opened.', '请在打开的窗口中完成登录。', '開いたウィンドウでログインを完了してください。'],
    'Redirigiendo al sistema...': ['Redirecting to the system...', '正在跳转到系统...', 'システムへ移動中...'],
    'Ventana emergente bloqueada': ['Pop-up blocked', '弹窗被拦截', 'ポップアップがブロックされました'],
    'Permite las ventanas emergentes para este sitio o usa el botón de abajo.': ['Allow pop-ups for this site or use the button below.', '请允许本站弹窗，或使用下方按钮。', 'このサイトのポップアップを許可するか、下のボタンを使用してください。'],
    'Continuar en esta pestaña': ['Continue in this tab', '在此标签页继续', 'このタブで続行'],
    'Autenticación cancelada.': ['Authentication cancelled.', '认证已取消。', '認証がキャンセルされました。'],

    // ===== Landing =====
    'Inicio': ['Home', '首页', 'ホーム'],
    'Nosotros': ['About Us', '关于我们', '会社情報'],
    'Tienda': ['Store', '商店', 'ストア'],
    'Ser Aliado': ['Become a Partner', '成为合作伙伴', 'パートナーになる'],
    'Contacto': ['Contact', '联系我们', 'お問い合わせ'],
    'Mi cuenta': ['My account', '我的账户', 'マイアカウント'],
    'Galletas 100% Venezolanas': ['100% Venezuelan Cookies', '100% 委内瑞拉饼干', '100% ベネズエラ産クッキー'],
    'Elaboradas con los más altos estándares de calidad y nutrición para toda la familia.': ['Made with the highest standards of quality and nutrition for the whole family.', '以最高的质量和营养标准制作，适合全家享用。', '家族みんなのために、最高水準の品質と栄養で作られています。'],
    'Ir a la Tienda': ['Go to Store', '前往商店', 'ストアへ'],
    '¿Quiénes somos?': ['Who are we?', '我们是谁？', '私たちについて'],
    'es una marca 100% venezolana, que cree en el crecimiento del país y su gente aun cuando el horizonte pinte obstáculos. Nacida en diciembre de 2014 como marca filial de': ['is a 100% Venezuelan brand that believes in the growth of the country and its people even when the horizon shows obstacles. Born in December 2014 as a subsidiary brand of', '是一个100%委内瑞拉品牌，即使前路充满障碍，也始终相信国家及其人民的成长。诞生于2014年12月，是', 'は、困難な状況でも国とその人々の成長を信じる100%ベネズエラのブランドです。2014年12月に'],
    'con el claro objetivo de satisfacer la alta y exigente demanda de los consumidores en Venezuela y fuera de ella, elaborando galletas con los más altos estándares de calidad y nutrición.': ['with the clear objective of satisfying the high and demanding needs of consumers in Venezuela and abroad, making cookies with the highest standards of quality and nutrition.', '的子品牌，目标明确：以最高的质量和营养标准生产饼干，满足委内瑞拉国内外消费者的高要求。', 'の子会社ブランドとして誕生し、最高水準の品質と栄養のクッキーを製造して、国内外の消費者の高い需要に応えることを目指しています。'],
    'Comprometidos con la calidad, la tradición y el sabor que caracteriza a los productos venezolanos.': ['Committed to the quality, tradition and flavor that characterizes Venezuelan products.', '致力于委内瑞拉产品所特有的品质、传统和风味。', 'ベネズエラ製品ならではの品質、伝統、味へのこだわり。'],
    'Nuestra Historia': ['Our History', '我们的历史', '私たちの歴史'],
    'Desde el año 2002 su fundador, el': ['Since 2002 its founder,', '自2002年起，其创始人', '2002年から創業者である'],
    ', quien con más de 20 años de trayectoria en el ramo comercial adquirió su primera máquina artesanal para elaborar galletas, lo que le proporcionó mayor rentabilidad en sus operaciones comerciales, gracias a la rápida aceptación en los hogares venezolanos, por su calidad y relación precio valor; el trabajo en el ramo galletero siguió fortaleciéndose poco a poco con la adquisición de nuevas maquinas.': [', with more than 20 years of experience in the commercial sector, acquired his first artisanal cookie machine, which provided greater profitability in his commercial operations thanks to the rapid acceptance in Venezuelan homes for its quality and price-value ratio; the cookie business continued to strengthen little by little with the acquisition of new machines.', '凭借在商业领域20多年的经验，购置了第一台手工饼干机，由于其品质和性价比迅速获得委内瑞拉家庭的认可，为其商业运营带来了更高的收益；随着新机器的不断购入，饼干业务逐步壮大。', 'は商業分野で20年以上の経験を持ち、最初の手作りクッキー製造機を購入しました。品質と価格価値の高さからベネズエラの家庭で急速に受け入れられ、事業の収益性が向上し、新しい機械の導入とともにクッキー事業は少しずつ強化されていきました。'],
    'Misión y Visión': ['Mission & Vision', '使命与愿景', 'ミッションとビジョン'],
    'Misión': ['Mission', '使命', 'ミッション'],
    'Visión': ['Vision', '愿景', 'ビジョン'],
    'Fabricar y comercializar, productos de galletería y pastelería, producidos bajo los más altos estándares de calidad, tecnología y un excelente talento humano, generando así la mayor suma de satisfacción y confianza a nuestros aliados comerciales y clientes.': ['To manufacture and market cookie and pastry products, produced under the highest standards of quality, technology and excellent human talent, thus generating the greatest satisfaction and trust for our business partners and customers.', '以最高的质量标准、技术和优秀的人才生产和销售饼干及糕点产品，为我们的商业伙伴和客户带来最大的满意和信任。', '最高水準の品質、技術、優れた人材のもとでクッキーと菓子製品を製造・販売し、ビジネスパートナーとお客様に最大の満足と信頼をお届けします。'],
    'Consolidarnos como una de las principales marcas de productos alimenticios en el país, anclándonos en el paladar de la familia venezolana siendo reconocidos por nuestra excelente calidad y relación precio/valor.': ['To consolidate ourselves as one of the leading food product brands in the country, anchoring ourselves in the palate of the Venezuelan family, being recognized for our excellent quality and price/value ratio.', '巩固我们作为国内领先食品品牌之一的地位，扎根于委内瑞拉家庭的味蕾，以卓越的品质和性价比获得认可。', '国内有数の食品ブランドとしての地位を確立し、優れた品質と価格価値で認められ、ベネズエラの家庭の味覚に根付くことを目指します。'],
    'Nuestros Valores': ['Our Values', '我们的价值观', '私たちの価値観'],
    'Honestidad': ['Honesty', '诚实', '誠実'],
    'Actuamos con transparencia y rectitud, en cada una de las facetas de nuestro quehacer diario.': ['We act with transparency and integrity in every facet of our daily work.', '我们在日常工作的每个方面都以透明和正直行事。', '日々の業務のあらゆる面で、透明性と誠実さをもって行動します。'],
    'Calidad': ['Quality', '品质', '品質'],
    'Cuidamos los detalles, manteniendo los estándares, la inocuidad y la utilización de materias primas certificadas.': ['We take care of the details, maintaining standards, food safety and the use of certified raw materials.', '我们注重细节，保持标准、食品安全并使用认证原材料。', '細部にまで気を配り、基準・食品安全を維持し、認証された原材料を使用します。'],
    'Responsabilidad': ['Responsibility', '责任', '責任'],
    'Cumplimos cabalmente con nuestros compromisos con ética, respeto y puntualidad.': ['We fully meet our commitments with ethics, respect and punctuality.', '我们以道德、尊重和守时全面履行承诺。', '倫理、敬意、時間厳守をもって約束を完全に果たします。'],
    'Productividad': ['Productivity', '生产力', '生産性'],
    'Somos altamente proactivos y eficientes, cuidamos nuestros recursos e invertimos sabiamente en el tiempo.': ['We are highly proactive and efficient, we take care of our resources and invest wisely in time.', '我们积极高效，珍惜资源，明智地投入时间。', '高い主体性と効率性を持ち、資源を大切にし、時間を賢く投資します。'],
    'Disciplina': ['Discipline', '纪律', '規律'],
    'Trabajamos de manera planificada, ordenada y constante, para alcanzar nuestros objetivos.': ['We work in a planned, orderly and constant manner to achieve our goals.', '我们有计划、有条理、持之以恒地工作，以实现目标。', '目標達成のために、計画的かつ秩序立てて継続的に働きます。'],
    'Competitividad': ['Competitiveness', '竞争力', '競争力'],
    'Garantizamos productos de excelente calidad y relación precio/beneficio a nuestros consumidores.': ['We guarantee products of excellent quality and price/benefit ratio to our consumers.', '我们向消费者保证产品品质卓越、性价比高。', '優れた品質とコストパフォーマンスの製品を消費者に保証します。'],
    'Únete a nuestro equipo de trabajo': ['Join our team', '加入我们的团队', 'チームに参加しよう'],
    '¿Quieres formar parte de la familia Naty\'s? Envía tu currículo vitae': ['Do you want to be part of the Naty\'s family? Send your resume', '想成为 Naty\'s 大家庭的一员吗？请发送您的简历', 'Naty\'s ファミリーの一員になりませんか？履歴書をお送りください'],
    'Marca 100% venezolana, comprometida con la calidad y el sabor que une a las familias.': ['100% Venezuelan brand, committed to the quality and flavor that brings families together.', '100% 委内瑞拉品牌，致力于以品质和美味凝聚家庭。', '家族を結ぶ品質と味にこだわる、100%ベネズエラのブランド。'],
    'Quiénes somos': ['Who we are', '关于我们', '私たちについて'],
    'Valores': ['Values', '价值观', '価値観'],
    'Ver catálogo': ['View catalog', '查看目录', 'カタログを見る'],
    'Comprar en línea': ['Buy online', '在线购买', 'オンライン購入'],
    'Ventas': ['Sales', '销售', '販売'],
    'Ser aliado comercial': ['Become a business partner', '成为商业伙伴', 'ビジネスパートナーになる'],
    'Información': ['Information', '信息', '情報'],
    '© 2024 Naty\'s - Larense de Alimentos, C.A. Todos los derechos reservados.': ['© 2024 Naty\'s - Larense de Alimentos, C.A. All rights reserved.', '© 2024 Naty\'s - Larense de Alimentos, C.A. 版权所有。', '© 2024 Naty\'s - Larense de Alimentos, C.A. 無断転載を禁じます。'],

    // ===== Otros =====
    'Campos obligatorios': ['Required fields', '必填字段', '必須項目'],
    'Notas adicionales...': ['Additional notes...', '附加备注...', '追加メモ...'],
    'Nombre del repartidor': ['Driver name', '配送员姓名', '配達員の名前']
  };

  // Reglas con variables (regex): plantillas [en, zh, ja]
  var PATTERNS = [
    {
      re: /^Mostrando registros del (\d[\d.,]*) al (\d[\d.,]*) de un total de (\d[\d.,]*) registros$/,
      t: ['Showing entries $1 to $2 of $3 total', '显示第 $1 至 $2 条，共 $3 条', '$1〜$2 件を表示（全 $3 件）']
    },
    { re: /^Actualizado: (.+)$/,            t: ['Updated: $1', '更新时间：$1', '更新：$1'] },
    { re: /^Tienes (\d+) nuevas$/,          t: ['You have $1 new', '您有 $1 条新通知', '新着 $1 件'] },
    { re: /^Pedidos agregados \((\d+)\)$/,  t: ['Added orders ($1)', '已添加订单（$1）', '追加された注文（$1）'] },
    { re: /^(\d+) cajas$/,                  t: ['$1 boxes', '$1 箱', '$1 箱'] },
    { re: /^Volver a (.+)$/,                t: ['Back to $1', '返回 $1', '$1 に戻る'] }
  ];

  var currentLang = localStorage.getItem(LANG_KEY) || 'es';
  if (VALID.indexOf(currentLang) === -1) currentLang = 'es';
  var applying = false; // evita bucles con el MutationObserver
  var debounceTimer = null;

  // ──────────────────────────────────────────────
  // Traducción de un texto (desde el original en español)
  // ──────────────────────────────────────────────
  function translateText(orig, lang) {
    if (lang === 'es') return orig;
    var idx = IDX[lang];
    var trimmed = orig.trim();
    if (trimmed === '') return orig;

    // diccionario exacto
    if (Object.prototype.hasOwnProperty.call(DICT, trimmed)) {
      return orig.replace(trimmed, DICT[trimmed][idx]);
    }
    // patrones con variables
    for (var i = 0; i < PATTERNS.length; i++) {
      var p = PATTERNS[i];
      if (p.re.test(trimmed)) {
        var rep = trimmed.replace(p.re, p.t[idx]);
        return orig.replace(trimmed, rep);
      }
    }
    return orig; // sin traducción disponible
  }

  // ──────────────────────────────────────────────
  // Recorre y traduce nodos de texto + atributos
  // ──────────────────────────────────────────────
  var SKIP_TAGS = { SCRIPT: 1, STYLE: 1, NOSCRIPT: 1, CODE: 1, PRE: 1 };

  function applyToDom(root, lang) {
    if (!root) return;
    applying = true;
    try {
      // nodos de texto
      var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
        acceptNode: function (node) {
          var p = node.parentElement;
          if (!p || SKIP_TAGS[p.tagName]) return NodeFilter.FILTER_REJECT;
          if (node.nodeValue.trim() === '') return NodeFilter.FILTER_REJECT;
          return NodeFilter.FILTER_ACCEPT;
        }
      });
      var node;
      while ((node = walker.nextNode())) {
        if (node.__i18nOrig === undefined) node.__i18nOrig = node.nodeValue;
        var nuevo = translateText(node.__i18nOrig, lang);
        if (node.nodeValue !== nuevo) node.nodeValue = nuevo;
      }

      // atributos: placeholder, title, value (solo botones/submit)
      var attrEls = (root.querySelectorAll
        ? root.querySelectorAll('[placeholder], [title], input[type="button"], input[type="submit"]')
        : []);
      for (var i = 0; i < attrEls.length; i++) {
        var el = attrEls[i];
        ['placeholder', 'title'].forEach(function (attr) {
          if (el.hasAttribute && el.hasAttribute(attr)) {
            var key = '__i18nOrig_' + attr;
            if (el[key] === undefined) el[key] = el.getAttribute(attr);
            var tr = translateText(el[key], lang);
            if (el.getAttribute(attr) !== tr) el.setAttribute(attr, tr);
          }
        });
        if ((el.type === 'button' || el.type === 'submit') && el.value) {
          if (el.__i18nOrig_value === undefined) el.__i18nOrig_value = el.value;
          var trv = translateText(el.__i18nOrig_value, lang);
          if (el.value !== trv) el.value = trv;
        }
      }
    } finally {
      // pequeña espera para que el observer ignore nuestros cambios
      setTimeout(function () { applying = false; }, 0);
    }
  }

  function applyLanguage(lang) {
    currentLang = lang;
    document.documentElement.lang =
      lang === 'zh' || lang === 'mandarin' ? 'zh-CN' :
      lang === 'ja' ? 'ja' : lang;
    applyToDom(document.body, lang);
    // título de la pestaña
    if (document.__i18nTitleOrig === undefined) document.__i18nTitleOrig = document.title;
    document.title = translateText(document.__i18nTitleOrig, lang);
    modificarModalIdioma();
  }

  // ──────────────────────────────────────────────
  // API pública
  // ──────────────────────────────────────────────

  // Abre el modal de selección de idioma
  window.abrirModalIdioma = function () {
    var modalEl = document.getElementById('idiomaModal');
    if (!modalEl) return;
    modificarModalIdioma();
    if (window.bootstrap && bootstrap.Modal) {
      var m = bootstrap.Modal.getOrCreateInstance(modalEl);
      m.show();
    } else if (window.$ && $.fn && $.fn.modal) {
      $(modalEl).modal('show'); // fallback Bootstrap 4 / jQuery
    }
  };

  // Selecciona idioma desde el modal y lo cierra
  window.seleccionarIdioma = function (lang) {
    window.cambiarIdioma(lang);
    var modalEl = document.getElementById('idiomaModal');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
      var m = bootstrap.Modal.getInstance(modalEl);
      if (m) m.hide();
    } else if (modalEl && window.$ && $.fn && $.fn.modal) {
      $(modalEl).modal('hide');
    }
  };

  // Cambia el idioma del sistema
  window.cambiarIdioma = function (lang) {
    if (VALID.indexOf(lang) === -1) return;
    localStorage.setItem(LANG_KEY, lang);
    applyLanguage(lang);
    // aviso pequeño
    if (window.Swal) {
      var titulos = {
        es: 'Idioma: Español',
        en: 'Language: English',
        zh: '语言：中文',
        mandarin: '语言：普通话',
        ja: '言語：日本語'
      };
      Swal.fire({
        toast: true, position: 'top-end', timer: 1600, showConfirmButton: false,
        backdrop: false,
        icon: 'success',
        title: titulos[lang],
        background: '#ffffff',
        color: '#1a1b2b',
      });
    }
  };

  // Marca el idioma activo dentro del modal
  function modificarModalIdioma() {
    VALID.forEach(function (l) {
      var item = document.getElementById('idiomaOpt_' + l);
      var check = document.getElementById('idiomaCheck_' + l);
      if (item) item.classList.toggle('idioma-activa', l === currentLang);
      if (check) check.style.display = (l === currentLang) ? '' : 'none';
    });
  }

  // ──────────────────────────────────────────────
  // Observer: traduce contenido dinámico (modales, AJAX, DataTables)
  // ──────────────────────────────────────────────
  function startObserver() {
    if (!window.MutationObserver) return;
    var obs = new MutationObserver(function () {
      if (applying || currentLang === 'es') return;
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(function () {
        applyToDom(document.body, currentLang);
      }, 120);
    });
    obs.observe(document.body, { childList: true, subtree: true, characterData: true });
  }

  // ──────────────────────────────────────────────
  // Init
  // ──────────────────────────────────────────────
  function init() {
    modificarModalIdioma();
    if (currentLang !== 'es') applyLanguage(currentLang);
    startObserver();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
