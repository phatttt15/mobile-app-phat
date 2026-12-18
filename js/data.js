/**
 * Mock Data for PHAT MBA Portal (Frontend Prototype)
 * ใช้แทนข้อมูลจาก Database ชั่วคราวก่อนเชื่อมต่อ Backend/PHP
 */
window.PHAT_MBA_DATA = {
  highlights: [
    {
      icon: '✦',
      title: 'Executive Strategy',
      description: 'เจาะลึกการวางกลยุทธ์องค์กรระดับสูงด้วยกรณีศึกษาจริงจากบริษัทชั้นนำในเอเชียและยุโรป'
    },
    {
      icon: '◈',
      title: 'AI & Digital Growth',
      description: 'ประยุกต์ใช้ AI, Data Analytics และโมเดลธุรกิจดิจิทัลเพื่อสร้างความได้เปรียบทางการแข่งขัน'
    },
    {
      icon: '✧',
      title: 'Luxury & Brand Equity',
      description: 'เรียนรู้ศาสตร์การสร้างแบรนด์มูลค่าสูง ประสบการณ์ลูกค้า และกลยุทธ์ตลาดพรีเมียม'
    },
    {
      icon: '❖',
      title: 'Private Networking',
      description: 'เชื่อมโยงเครือข่ายผู้บริหาร ผู้ก่อตั้งธุรกิจ และ Mentor ระดับ C-Level อย่างใกล้ชิด'
    }
  ],

  courses: [
    {
      id: 'mba-101',
      code: 'MBA 701',
      category: 'strategy',
      categoryLabel: 'กลยุทธ์และการจัดการ',
      title: 'Corporate Strategy & Competitive Advantage',
      summary: 'วิเคราะห์โครงสร้างอุตสาหกรรมและการตัดสินใจเชิงกลยุทธ์ในสภาวะตลาดผันผวน',
      description:
        'ศึกษาการออกแบบกลยุทธ์องค์กร การควบรวมกิจการ (M&A) การขยายตลาดสู่ระดับภูมิภาค และการบริหารพอร์ตโฟลิโอธุรกิจอย่างยั่งยืนผ่านกรณีศึกษาจริง',
      credits: '3 หน่วยกิต',
      format: 'Executive Seminar & Case Study'
    },
    {
      id: 'mba-102',
      code: 'MBA 714',
      category: 'finance',
      categoryLabel: 'การเงินและการลงทุน',
      title: 'Strategic Corporate Finance & Valuation',
      summary: 'การประเมินมูลค่ากิจการ โครงสร้างเงินทุน และการบริหารความเสี่ยงทางการเงิน',
      description:
        'เจาะลึกการวิเคราะห์งบการเงินเชิงบริหาร การประเมินมูลค่าโครงการและกิจการ (DCF & Multiples) รวมถึงการระดมทุนสำหรับธุรกิจเติบโตสูง',
      credits: '3 หน่วยกิต',
      format: 'Workshop & Financial Modeling'
    },
    {
      id: 'mba-103',
      code: 'MBA 722',
      category: 'innovation',
      categoryLabel: 'นวัตกรรมและดิจิทัล',
      title: 'AI Transformation & Data-Driven Decision',
      summary: 'นำเทคโนโลยี AI และข้อมูลเชิงลึกมาขับเคลื่อนการตัดสินใจระดับผู้บริหาร',
      description:
        'เรียนรู้กรอบการทรานส์ฟอร์มองค์กรด้วย AI การกำกับดูแลข้อมูล (Data Governance) และการประเมินความคุ้มค่าของการลงทุนด้านเทคโนโลยี',
      credits: '3 หน่วยกิต',
      format: 'Applied Lab & Guest Talk'
    },
    {
      id: 'mba-104',
      code: 'MBA 730',
      category: 'leadership',
      categoryLabel: 'ภาวะผู้นำและแบรนด์',
      title: 'Luxury Brand Management & Experience',
      summary: 'กลยุทธ์การสร้างแบรนด์หรูหรา การเล่าเรื่อง และประสบการณ์ลูกค้าแบบไร้รอยต่อ',
      description:
        'ทำความเข้าใจจิตวิทยาผู้บริโภคระดับพรีเมียม การวางตำแหน่งแบรนด์ (Brand Positioning) และการรักษาคุณค่าแบรนด์ในยุค Omni-channel',
      credits: '3 หน่วยกิต',
      format: 'Studio & Brand Critique'
    },
    {
      id: 'mba-105',
      code: 'MBA 738',
      category: 'leadership',
      categoryLabel: 'ภาวะผู้นำและแบรนด์',
      title: 'Executive Leadership & Negotiation',
      summary: 'ศิลปะการเจรจาต่อรองระดับสูง การสื่อสารในภาวะวิกฤต และการสร้างวัฒนธรรมองค์กร',
      description:
        'ฝึกปฏิบัติการเจรจาต่อรองทางธุรกิจ การบริหารความขัดแย้ง และการพัฒนาทักษะผู้นำที่สร้างแรงบันดาลใจให้กับทีมงานข้ามสายงาน',
      credits: '3 หน่วยกิต',
      format: 'Simulation & Coaching'
    },
    {
      id: 'mba-106',
      code: 'MBA 745',
      category: 'finance',
      categoryLabel: 'การเงินและการลงทุน',
      title: 'Venture Capital & Sustainable Investing',
      summary: 'การลงทุนในสตาร์ทอัพ ESG และการบริหารความมั่งคั่งเชิงกลยุทธ์',
      description:
        'ศึกษาแนวคิดการลงทุนแบบ Venture Capital การประเมินความเสี่ยงด้านความยั่งยืน (ESG) และการจัดพอร์ตการลงทุนเพื่อการเติบโตระยะยาว',
      credits: '3 หน่วยกิต',
      format: 'Pitch Review & Seminar'
    }
  ],

  faculty: [
    {
      initials: 'ดร.พ',
      name: 'รศ. ดร.ภัทราภรณ์ ศิริวัฒน์',
      role: 'ผู้อำนวยการหลักสูตร • Strategic Management',
      bio: 'ผู้เชี่ยวชาญด้านกลยุทธ์องค์กรและการปรับตัวทางธุรกิจ ประสบการณ์ที่ปรึกษาองค์กรชั้นนำกว่า 15 ปี'
    },
    {
      initials: 'ดร.ณ',
      name: 'ผศ. ดร.ณัฐพงศ์ วรางกูร',
      role: 'หัวหน้ากลุ่มวิชา • Corporate Finance & M&A',
      bio: 'อดีตที่ปรึกษาทางการเงินและวาณิชธนกิจ เชี่ยวชาญด้านการประเมินมูลค่ากิจการและตลาดทุน'
    },
    {
      initials: 'อ.ป',
      name: 'ดร.ปวีณา อัครเดชา',
      role: 'ผู้เชี่ยวชาญ • Luxury Brand & Digital AI',
      bio: 'นักกลยุทธ์แบรนด์ระดับภูมิภาคและผู้บุกเบิกการประยุกต์ใช้ AI ในประสบการณ์ลูกค้าพรีเมียม'
    }
  ]
};
