(() => {
  // exact palette sampled from the image
  const C = {
    coral:  "#F37B5F",
    mint:   "#72C6A9",
    orange: "#FF8C3A",
    blue:   "#74B5E9",
    yellow: "#EFBE1F",
    purple: "#CE7EBC",
    pink:   "#E48A9C",
    gray:   "#867D73",
  };

  // exact per-line, per-character mapping
  const colorMap = [
    // じ ぶ ん ら し さ を 、 
    [C.coral, C.mint, C.orange, C.blue, C.yellow, C.purple, C.pink, C.gray],

    // 力 に 変 え る 。
    [C.pink, C.yellow, C.mint, C.blue, C.orange, C.gray],

    // そ の ー 歩 を
    [C.yellow, C.blue, C.coral, C.purple, C.mint],

    // T O T O F U L L か ら 一 緒 に 。
    [C.coral, C.mint, C.orange, C.blue, C.yellow, C.purple, C.gray, C.pink, C.yellow, C.blue, C.pink, C.purple, C.mint, C.gray],

     [
      C.coral,  // 十
      C.mint,   // 人
      C.orange, // 十
      C.blue,   // 色
      "",       // space
      C.gray,   // ✕
      "",       // space
      C.yellow, // カ
      C.purple, // ラ
      C.pink,   // フ
      C.blue,   // ル
    ],
  ];

  const lines = document.querySelectorAll(".js-multicolor > span");
  lines.forEach((line, lineIndex) => {
    const chars = [...line.textContent];
    line.textContent = "";
    chars.forEach((ch, i) => {
      const s = document.createElement("span");
      s.textContent = ch;
      s.style.color = (colorMap[lineIndex] && colorMap[lineIndex][i]) ? colorMap[lineIndex][i] : "";
      line.appendChild(s);
    });
  });
})();
