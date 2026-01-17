TTF 폰트와 문자셋 파일을 기반으로 OMSI용 OFT 폰트를 생성함.

---

## 요구 사항

- PHP 7.4 이상(아마도)
- gd, mbstring Extension

---

## 파일 구조
```
├─ convert.php
├─ charset.txt
├─ solar system.ttf
└─ output/
　├─ solar system font.bmp
　└─ solar system font.oft
```
`/output/` 내용물은 실행 시 자동으로 생성됨.

---

## 사용 방법

1. 문자셋 파일(`charset.txt`)에 OFT 폰트에 포함시킬 문자들을 입력.
2. `convert.php` 상단에서 옵션 수정.
```php
$font = [
    "name"     => "./solar system.ttf", //←원본 ttf파일 경로
    "charset"  => "charset.txt",        //←문자셋 파일
    "size"     => 20,                   //←글자 크기
    "height"   => 28,                   //←한 줄당 높이
    "baseline" => 24                    //←높이 기준(지정한 높이 내에서 삐져나가지 않게 설정)
];

$oft = [
    "name"  => "solar system font", //←출력 oft폰트 이름
    "width" => 1024,                //←출력 이미지 가로폭(세로는 자동조절)
    "comment" => "nanana"           //←oft파일 상단 주석부분 기입내용
];
```
3. 스크립트 실행
```
php convert.php
```

---

oft 폰트에 대한 설명: https://reboot.omsi-webdisk.de/wiki/entry/35-fonts/ 참조
