// Anthropic Academy（Skilljar）課程結業證書，2026/11 取得。
// 連結是 Skilljar 的驗證頁，上面印姓名與完成日期。
export interface Cert {
  title: string
  id: string
}

export const certUrl = (id: string) => `https://verify.skilljar.com/c/${id}`

// 開發與工具類：前四張直接顯示，其餘收進「其他」
export const devCerts: Cert[] = [
  { title: 'Claude Code in Action', id: 'jfufrbmvm6xt' },
  { title: 'Building with the Claude API', id: 'vf7dfjjqak69' },
  { title: 'Introduction to Model Context Protocol', id: '7ne6tj38q8bh' },
  { title: 'Introduction to agent skills', id: '5fwkayqx5pum' },
  { title: 'Introduction to subagents', id: 'xzxwawb5pfo6' },
  { title: 'Model Context Protocol: Advanced Topics', id: 'yex9qkzqzrzh' },
  { title: 'Claude Code 101', id: '7shzh79spu2z' },
  { title: 'Claude Platform 101', id: 'fwckqxz4s8xt' },
  { title: 'Claude with Amazon Bedrock', id: 'bqs4hbi4c8h8' },
  { title: 'Claude on Google Cloud', id: 'kq4mo63eqvca' },
  { title: 'Introduction to Claude Cowork', id: '7a9i4tiy67ys' },
  { title: 'Claude 101', id: 'wk3rd2jjbey3' },
  { title: 'Deploying Claude Enterprise with Confidence', id: 'n6wt99q6z9wz' },
]

// AI 素養類（AI Fluency 系列）
export const fluencyCerts: Cert[] = [
  { title: 'AI Fluency: Framework & Foundations', id: '782ef7t3ofbk' },
  { title: 'AI Capabilities and Limitations', id: '2xb2amexrgwe' },
  { title: 'AI Fluency for Builders', id: 'psv43oipmykj' },
  { title: 'AI Fluency for students', id: '35cm25t5gcuh' },
  { title: 'AI Fluency for Creative Work', id: 'sttynokswesf' },
  { title: 'AI Fluency for Small Businesses', id: 'wx223ippvjue' },
  { title: 'AI Fluency for nonprofits', id: 'renfy39iux5r' },
  { title: 'AI Fluency for educators', id: 'rk5797tcjo8h' },
  { title: 'Teaching AI Fluency', id: '4om3zyr93ei6' },
  { title: 'AI Fluency for pK–12 Educators', id: 'emuw68eyrocv' },
]

export const certCount = devCerts.length + fluencyCerts.length
