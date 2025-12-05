<?php
// Включаем отчеты об ошибках и исключениях для MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Устанавливаем уровень отчетности об ошибках для PHP
error_reporting(E_ERROR | E_PARSE);
// Определение класса PdoConnect для установки соединения с БД
class PdoConnect {
   // Константы для параметров подключения к БД
   private const HOST = 'localhost';
   private const DB = 'instrumentovremont';
   private const USER = 'instrumentovremont';
   private const PASS = 'Samvel_3001!';
   private const CHARSET = 'utf8';
   // Статическая переменная для хранения единственного экземпляра класса
   protected static $_instance;
   // Переменные для хранения строк DSN и опций подключения
   protected $DSN;
   protected $OPD;
   // Переменная для хранения экземпляра объекта PDO
   public $PDO;
   // Приватный конструктор для инициализации подключения
   private function __construct(){
    // Формируем строку DSN для подключения к БД
    $this->DSN = "mysql:host=" . self::HOST . ";dbname=" . self::DB . ";charset=" . self::CHARSET;

    // Определяем опции подключения для PDO
    $this->OPD = array(
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		);
    // Создаем экземпляр объекта PDO для подключения к БД
    $this->PDO = new PDO($this->DSN, self::USER, self::PASS, $this->OPD);
   }
   // Статический метод для получения единственного экземпляра класса
   public static function getInstance(){

     // Если экземпляр еще не создан, создаем его
     if (self::$_instance === null)
        self::$_instance = new self;

      // Возвращаем экземпляр класса
      return self::$_instance;
   }

   // Запрещаем клонирование объекта
   public function ___clone(){}
   // Запрещаем десериализацию объекта
   public function ___wakeup(){}
}
