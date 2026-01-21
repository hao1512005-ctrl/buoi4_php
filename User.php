<?php
class User {

    private $name;
    private $email;
    private $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }

    public function login($inputEmail, $inputPassword) {
        if ($inputEmail === $this->email && $inputPassword === $this->password) {
            return "Đăng nhập thành công";
        } else {
            return "Sai thông tin";
        }
    }
}

$user = new User("Nguyễn Thị Hảo", "hao@gmail.com", "123456");

echo "Tên: " . $user->getName() . "<br>";
echo "Email: " . $user->getEmail() . "<br>";

echo $user->login("hao@gmail.com", "123456");
?>
