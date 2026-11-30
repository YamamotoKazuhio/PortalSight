<x-app-layout>
    @section('title', '株式会社○○ 就業規則')

    <style>
        nav .max-w-7xl > div > div:first-child {
            display: none !important;
        }
        nav .max-w-7xl > div {
            justify-content: flex-end !important;
        }
    </style>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                株式会社◯◯ 就業規則
            </h2>
            <a href="{{ route('dashboard') }}" class="text-sm text-blue-600 hover:underline">
                &larr; ダッシュボードに戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 space-y-8 text-gray-800 leading-relaxed">
                
                <!-- ヘッダー情報 -->
                <div class="border-b pb-4 text-center">
                    <h1 class="text-2xl font-bold text-gray-900">株式会社◯◯ 就業規則</h1>
                    <p class="text-sm text-gray-500 mt-1">作成日：2026/X/XX ／ 施行日：2026/X/XX</p>
                </div>

                <!-- 目次 -->
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">目次</h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-blue-600">
                        <li><a href="#chapter1" class="hover:underline">第1章 総則</a></li>
                        <li><a href="#chapter2" class="hover:underline">第2章 人事</a></li>
                        <li><a href="#chapter3" class="hover:underline">第3章 勤務規律および服務</a></li>
                        <li><a href="#chapter4" class="hover:underline">第4章 労働時間、休憩および休日</a></li>
                        <li><a href="#chapter5" class="hover:underline">第5章 休暇等</a></li>
                        <li><a href="#chapter6" class="hover:underline">第6章 賃金および退職金</a></li>
                        <li><a href="#chapter7" class="hover:underline">第7章 懲戒</a></li>
                        <li><a href="#chapter8" class="hover:underline">第8章 安全衛生および災害補償</a></li>
                        <li><a href="#supplementary" class="hover:underline">附則</a></li>
                    </ul>
                </div>

                <!-- 本文セクション -->
                <div class="space-y-6">
                    
                    <!-- 第1章 -->
                    <section id="chapter1" class="space-y-3">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第1章 総則</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第1条（目的）</strong><br>本規則は、労働基準法（以下「労基法」という。）第89条の規定に基づき、◯◯株式会社（以下「会社」という。）の従業員の就業に関する条件、サービス規律その他の事項を定めるものである。</p>
                            <p><strong>第2条（適用範囲）</strong><br>本規則は、会社に勤務する正社員に適用する。<br>パートタイマー、契約社員、派遣社員等の就業に関しては、別に定めるところによる。</p>
                            <p><strong>第3条（法令優先の原則および優先順位）</strong><br>本規則および本規則に附帯する諸規定の定めが、労働法その他の関係法令（労働基準法、労働契約法、育児・介護休業法、男女雇用機会均等法等を含むがこれらに限らない。）の公序強制規定に反する場合、その違反部分については法令の規定を優先して適用する。<br>労働条件の適用優先順位は、法令、労働協約、就業規則、労働契約の順とする。</p>
                            <p><strong>第4条（規則の遵守義務）</strong><br>会社および従業員は、互いに本規則を誠実に遵守し、その実行に努めなければならない。</p>
                        </div>
                    </section>

                    <!-- 第2章 -->
                    <section id="chapter2" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第2章 人事</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第5条（採用および採用時の提出書類）</strong><br>会社は、入社を希望する者の中から選考を行い、合格した者を従業員として採用する。<br>採用された者は、指名された日までに指定された書類を提出しなければならない。</p>
                            <p><strong>第6条（試用期間）</strong><br>従業員として新たに採用した者については、入社の日から3か月間を試用期間とする。<br>会社が特別の事情があると認めたときは、試用期間を短縮または延長（最長6か月まで）することがある。</p>
                            <p><strong>第7条（配置転換・出向）</strong><br>会社は、業務上の必要性がある場合、労働契約の範囲内において、従業員に対し配置転換、転勤、または関係会社への出向を命じることがある。<br>正当な理由がない限り、従業員はこれを拒否することができない。</p>
                        </div>
                    </section>

                    <!-- 第3章 -->
                    <section id="chapter3" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第3章 勤務規律および服務</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第8条（服務規律）</strong><br>従業員は、会社の指示に従い、誠実に職務を遂行しなければならない。また、以下の事項を遵守しなければならない。</p>
                            <ul class="list-disc list-inside pl-4 space-y-1 text-gray-700">
                                <li>許可なく職務を離れ、または私用のために職場を離れないこと。</li>
                                <li>会社の機密情報、個人情報、取引先情報を漏洩しないこと。</li>
                                <li>ハラスメント（パワーハラスメント、セクシャルハラスメント、マタニティハラスメント等）を行わないこと。</li>
                            </ul>
                        </div>
                    </section>

                    <!-- 第4章 -->
                    <section id="chapter4" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第4章 労働時間、休憩および休日</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第9条（所定労働時間および休憩時間）</strong><br>従業員の所定労働時間は、1日8時間、1週間あたり40時間とする。<br>始業・終業の時刻および休憩時間は以下のとおりとする。</p>
                            <p class="pl-4 text-gray-700">始業時刻: 9時00分<br>終業時刻: 18時00分<br>休憩時間: 12時00分から13時00分（60分）</p>
                            <p><strong>第10条（休日）</strong><br>休日（所定休日）は、以下のとおりとする。</p>
                            <ul class="list-disc list-inside pl-4 space-y-1 text-gray-700">
                                <li>土曜日および日曜日</li>
                                <li>国の祝日</li>
                                <li>年末年始（12月29日～1月3日）</li>
                            </ul>
                            <p class="text-gray-700 mt-1">業務の都合により、事前に通知のうえ休日を他の日に振り替えることがある。</p>
                        </div>
                    </section>

                    <!-- 第5章 -->
                    <section id="chapter5" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第5章 休暇等</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第11条（年次有給休暇）</strong><br>雇入れの日から6か月間継続勤務し、全労働日の8割以上出勤した従業員に対し、労基法第39条に基づき年次有給休暇を付与する。<br>年間10日以上の年次有給休暇が付与される従業員に対しては、そのうち5日について、会社が時期を指定して取得させるものとする。</p>
                            <p><strong>第12条（育児・介護休業等）</strong><br>従業員の育児および介護に関する休業、時間外労働の制限、短時間勤務等については、「育児・介護休業規律」の定めるところによる。</p>
                        </div>
                    </section>

                    <!-- 第6章 -->
                    <section id="chapter6" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第6章 賃金および退職金</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第13条（賃金）</strong> 従業員の賃金の構成、計算方法、支払方法および昇給・賞与に関しては、「賃金規程」の定めるところによる。</p>
                            <p><strong>第14条（退職および定年）</strong><br>従業員が自己の都合により退職しようとするときは、退職しようとする日の30日前までに文書で申し出なければならない。<br>従業員の定年は満60歳とし、定年に達した月の末日をもって退職とする。ただし、希望者については関係法令に基づき再雇用制度を適用する。</p>
                            <p><strong>第15条（解雇）</strong><br>従業員が次のいずれかに該当するときは、解雇することがある。</p>
                            <ul class="list-disc list-inside pl-4 space-y-1 text-gray-700">
                                <li>勤務成績または業務能率が著しく不良で、改善の見込みがないとき。</li>
                                <li>精神または身体の障害により、業務の遂行に耐えられないと認められるとき。</li>
                                <li>著しい服務規律違反または重大な懲戒事由に該当したとき。</li>
                                <li>やむを得ない事業上の都合により、縮小または閉鎖を余儀なくされたとき。</li>
                            </ul>
                            <p class="text-gray-700 mt-1">前項の規定による解雇に際しては、労基法第20条の規定に基づき、原則として30日前に予告するか、または30日分以上の平均賃金（解雇予告手当）を支払う。</p>
                        </div>
                    </section>

                    <!-- 第7章・第8章 -->
                    <section id="chapter7" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第7章 懲戒</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第16条（懲戒の種類）</strong> 懲戒は、その程度に応じ、けん責、減給、出勤停止、昇級停止、懲戒解雇とする。懲戒の具体的な要件および手続は、「懲戒規程」による。</p>
                        </div>
                    </section>

                    <section class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">第8章 安全衛生および災害補償</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p><strong>第17条（安全衛生）</strong> 会社および従業員は、労働安全衛生法その他の関係法令を遵守し、職場の安全確保と健康増進に努めなければならない。</p>
                        </div>
                    </section>

                    <!-- 附則 -->
                    <section id="supplementary" class="space-y-3 pt-4 border-t">
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-3">附則</h3>
                        <div class="pl-4 space-y-2 text-sm">
                            <p>本規則は、2026年◯月◯日より施行する。</p>
                            <p class="text-gray-600 text-xs mt-2">1000人規模の事業所運営に伴い必要となる詳細事項（事業場外みなし労働時間制、フレックスタイム制、各種手当、安全衛生管理体制等）については、各別規程（「賃金規程」「育児・介護休業規程」「安全衛生規程」等）で具体的に定める。</p>
                        </div>
                    </section>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>