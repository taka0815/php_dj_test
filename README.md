# 🎧 PHP DJ — Laravel Live Japan Tribute

**PHP で DJ ができる Laravel 製のサイト**です。

Laravel Live Japan 2026(2026年5月26–27日・立川ステージガーデン)で行われた
Marcel Pociot 氏のトーク **「Making Music with PHP」**(締めの言葉は *"Build weird stuff."*)に
インスパイアされて作りました。

## 特徴

- **全サウンドが PHP 製** — キック・スネア・ハイハット・クラップ・ベース・シンセスタブなど
  15 種類のサンプルを、外部音源を一切使わず `app/Audio/Synth.php` が純粋な PHP の数式で
  波形合成し、WAV としてブラウザに配信します。
- **2 デッキ DJ コンソール** — DECK A / DECK B それぞれに 16 ステップシーケンサー、
  BPM スライダー、ローパスフィルター、パターンプリセットを搭載。
- **クロスフェーダー** — イコールパワー・カーブで 2 つのデッキをミックス。
- **プリセットパターン** — Tachikawa House / Tokyo Techno / Shibuya Breaks / Showa Park Chill。
  グリッドをクリックして自由に打ち込みも可能(BASS / STAB 行はクリックでノートが循環)。
- **BPM SYNC・スペクトラムメーター・レコード回転アニメ**付き。

## 動かし方

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

ブラウザで <http://localhost:8000> を開き、**START DJ SET** を押すと
PHP が合成したサンプルが読み込まれ、DJ プレイを開始できます。
スペースキーで両デッキ同時スタート/ストップ。

## API

| エンドポイント | 内容 |
| --- | --- |
| `GET /` | DJ コンソール(UI) |
| `GET /api/samples` | 合成できるサンプルの一覧(JSON) |
| `GET /api/sample/{name}` | サンプルをその場で PHP が波形合成して WAV で返す |

例: `curl -o kick.wav http://localhost:8000/api/sample/kick`

## 仕組み

1. `App\Audio\Synth` がサイン波・ノコギリ波・ノイズとエンベロープだけで
   ドラム/ベース/コードの波形を計算し、16bit / 44.1kHz mono の WAV にパックします
   (909 風キックはピッチスイープ、クラップは 3 連バースト、ハイハットはハイパスノイズ)。
2. ブラウザは起動時に全サンプルを `fetch` して Web Audio API でデコード。
3. ルックアヘッド方式のステップシーケンサーが各デッキの BPM で発音をスケジュールし、
   GainNode + BiquadFilter + クロスフェーダーを通ってミックスされます。

## テスト

```bash
php artisan test
```

トップページの表示、サンプル一覧、全サンプルの WAV ヘッダー整合性、404 応答を検証しています。

---

> “Build weird stuff.” — Marcel Pociot, *Making Music with PHP*, Laravel Live Japan 2026
