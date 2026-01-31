import { useEffect } from 'react'
import useAuthStore from './store/authStore'
import axiosClient from './api/axiosClient'

export default function App() {
  const init = useAuthStore((s) => s.init)
  const user = useAuthStore((s) => s.user)

  useEffect(() => {
    init()
  }, [])

  const testHackathons = async () => {
    try {
      const res = await axiosClient.get('/hackathons')
      alert(JSON.stringify(res.data))
    } catch (e) {
      alert('Error: ' + e.message)
    }
  }

  return (
    <div className="p-6">
      <h1 className="text-2xl font-semibold mb-4">DevSphere - Minimal Front</h1>
      <div className="mb-4">
        <button onClick={testHackathons} className="px-4 py-2 bg-indigo-600 rounded">Get Hackathons</button>
      </div>
      <div>
        <pre>{JSON.stringify(user, null, 2)}</pre>
      </div>
    </div>
  )
}
